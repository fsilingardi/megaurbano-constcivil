<?php

namespace App\Http\Controllers;

use App\Models\Orcamento;
use App\Models\Obra;
use App\Models\Composicao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class OrcamentoController extends Controller
{
    public function index()
    {
        $orcamentos = Orcamento::with('obra')->get();
        return view('orcamentos.index', compact('orcamentos'));
    }

    public function create()
    {
        $obras = Obra::orderBy('nome_obra')->get();
        $composicoes = Composicao::orderBy('nome')->get();
        return view('orcamentos.create', compact('obras', 'composicoes'));
    }

    public function store(Request $request)
    {
        $dadosValidados = $request->validate([
            'id_obra' => 'required|exists:obras,id_obra',
            'nome' => 'required|string|max:255',
            'data_validade' => 'required|date',
            'percentual_bdi' => 'required|numeric|min:0',
            'itens' => 'required|array|min:1',
            'itens.*.id_composicao' => 'required|exists:composicoes,id_composicao',
            'itens.*.quantidade' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($dadosValidados) {
            $orcamento = Orcamento::create([
                'id_obra' => $dadosValidados['id_obra'],
                'nome' => $dadosValidados['nome'],
                'data_validade' => $dadosValidados['data_validade'],
                'percentual_bdi' => $dadosValidados['percentual_bdi'],
                'user_id' => auth()->id(),
                'status' => 'Em Elaboração',
            ]);

            $itensParaSincronizar = [];
            foreach ($dadosValidados['itens'] as $item) {
                $composicao = Composicao::with('insumos')->find($item['id_composicao']);
                $custoUnitarioCongelado = 0;
                foreach ($composicao->insumos as $insumo) {
                    $custoUnitarioCongelado += $insumo->pivot->quantidade * $insumo->preco_unitario;
                }

                $itensParaSincronizar[$item['id_composicao']] = [
                    'quantidade' => $item['quantidade'],
                    'custo_unitario_congelado' => $custoUnitarioCongelado
                ];
            }

            $orcamento->itens()->sync($itensParaSincronizar);
        });

        return redirect()->route('orcamentos.index')->with('sucesso', 'Orçamento criado com sucesso!');
    }

    public function show(Orcamento $orcamento)
    {
        $orcamento->load('obra.cliente', 'itens');

        $custoDiretoTotal = 0;
        foreach ($orcamento->itens as $item) {
            $item->custo_total_item = $item->pivot->custo_unitario_congelado * $item->pivot->quantidade;
            $custoDiretoTotal += $item->custo_total_item;
        }

        $valorBDI = $custoDiretoTotal * ($orcamento->percentual_bdi / 100);
        $precoVendaFinal = $custoDiretoTotal + $valorBDI;

        return view('orcamentos.show', compact(
            'orcamento',
            'custoDiretoTotal',
            'valorBDI',
            'precoVendaFinal'
        ));
    }

    public function edit(Orcamento $orcamento)
    {
        $orcamento->load('itens');
        $obras = Obra::orderBy('nome_obra')->get();
        $composicoesDisponiveis = Composicao::orderBy('nome')->get();
        return view('orcamentos.edit', compact('orcamento', 'obras', 'composicoesDisponiveis'));
    }

    public function update(Request $request, Orcamento $orcamento)
    {
        $dadosValidados = $request->validate([
            'id_obra' => 'required|exists:obras,id_obra',
            'nome' => 'required|string|max:255',
            'data_validade' => 'required|date',
            'percentual_bdi' => 'required|numeric|min:0',
            'itens' => 'required|array|min:1',
            'itens.*.id_composicao' => 'required|exists:composicoes,id_composicao',
            'itens.*.quantidade' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($dadosValidados, $orcamento) {
            $orcamento->update([
                'id_obra' => $dadosValidados['id_obra'],
                'nome' => $dadosValidados['nome'],
                'data_validade' => $dadosValidados['data_validade'],
                'percentual_bdi' => $dadosValidados['percentual_bdi'],
            ]);

            $itensParaSincronizar = [];
            foreach ($dadosValidados['itens'] as $item) {
                $composicao = Composicao::with('insumos')->find($item['id_composicao']);
                $custoUnitarioCongelado = 0;
                foreach ($composicao->insumos as $insumo) {
                    $custoUnitarioCongelado += $insumo->pivot->quantidade * $insumo->preco_unitario;
                }

                $itensParaSincronizar[$item['id_composicao']] = [
                    'quantidade' => $item['quantidade'],
                    'custo_unitario_congelado' => $custoUnitarioCongelado
                ];
            }

            $orcamento->itens()->sync($itensParaSincronizar);
        });

        return redirect()->route('orcamentos.index')->with('sucesso', 'Orçamento atualizado com sucesso!');
    }

    public function destroy(Orcamento $orcamento)
    {
        $orcamento->delete();
        return redirect()->route('orcamentos.index')->with('sucesso', 'Orçamento apagado com sucesso!');
    }

    public function updateStatus(Request $request, Orcamento $orcamento)
    {
        $novoStatus = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in(['Aprovado', 'Reprovado', 'Cancelado', 'Pausado', 'Concluído', 'Em Elaboração']),
            ]
        ])['status'];

        if ($novoStatus === 'Aprovado') {
            $obra = $orcamento->obra;
            if ($obra && $obra->status_obra === 'Em Orçamento') {
                $obra->update(['status_obra' => 'Em Andamento']);
            }
        }

        $orcamento->update(['status' => $novoStatus]);

        return redirect()->back()->with('sucesso', 'Status do orçamento atualizado para "' . $novoStatus . '"!');
    }

    public function gerarPdf(Orcamento $orcamento)
    {
        $orcamento->load('obra.cliente', 'itens');

        $custoDiretoTotal = 0;
        foreach ($orcamento->itens as $item) {
            $item->custo_total_item = $item->pivot->custo_unitario_congelado * $item->pivot->quantidade;
            $custoDiretoTotal += $item->custo_total_item;
        }

        $valorBDI = $custoDiretoTotal * ($orcamento->percentual_bdi / 100);
        $precoVendaFinal = $custoDiretoTotal + $valorBDI;

        $dados = [
            'orcamento' => $orcamento,
            'custoDiretoTotal' => $custoDiretoTotal,
            'valorBDI' => $valorBDI,
            'precoVendaFinal' => $precoVendaFinal,
            'empresa' => auth()->user(),
        ];

        $pdf = PDF::loadView('orcamentos.orcamento_pdf', $dados);

        // Lógica melhorada para o nome do arquivo
        $numeroOrcamento = str_pad($orcamento->id_orcamento, 4, '0', STR_PAD_LEFT);
        $primeiroNomeCliente = explode(' ', $orcamento->obra->cliente->nome_cliente ?? 'Cliente')[0];
        $nomeClienteSlug = Str::slug($primeiroNomeCliente);
        $nomeOrcamentoSlug = Str::slug($orcamento->nome);

        $nomeArquivo = "orcamento-nr{$numeroOrcamento}-{$nomeClienteSlug}-{$nomeOrcamentoSlug}.pdf";

        return $pdf->download($nomeArquivo);
    }
}