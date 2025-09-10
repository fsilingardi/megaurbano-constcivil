<?php

namespace App\Http\Controllers;

use App\Models\Composicao;
use App\Models\Insumo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComposicaoController extends Controller
{
    /**
     * Exibe uma lista do recurso com o custo calculado.
     */
    public function index()
    {
        // Carrega as composições já com os seus insumos para otimizar a consulta
        $composicoes = Composicao::with('insumos')->get();

        // Itera sobre cada composição para calcular o seu custo unitário
        foreach ($composicoes as $composicao) {
            $custoUnitario = 0;
            foreach ($composicao->insumos as $insumo) {
                // Soma o custo de cada insumo (quantidade * preço)
                $custoUnitario += $insumo->pivot->quantidade * $insumo->preco_unitario;
            }
            // Adiciona o valor calculado como uma nova propriedade ao objeto
            $composicao->custo_unitario_calculado = $custoUnitario;
        }

        return view('composicoes.index', compact('composicoes'));
    }

    /**
     * Mostra o formulário para criar um novo recurso.
     */
    public function create()
    {
        $insumos = Insumo::orderBy('nome')->get();
        return view('composicoes.create', compact('insumos'));
    }

    /**
     * Armazena um novo recurso.
     */
    public function store(Request $request)
    {
        $dadosValidados = $request->validate([
            'nome' => 'required|string|max:255',
            'unidade_medida' => 'required|string|max:20',
            'insumos' => 'required|array|min:1',
            'insumos.*.id' => 'required|exists:insumos,id_insumo',
            'insumos.*.quantidade' => 'required|numeric|min:0.0001',
        ]);

        DB::transaction(function () use ($dadosValidados) {
            $composicao = Composicao::create([
                'nome' => $dadosValidados['nome'],
                'unidade_medida' => $dadosValidados['unidade_medida'],
                'user_id' => auth()->id(),
            ]);

            $insumosParaSincronizar = [];
            foreach ($dadosValidados['insumos'] as $insumo) {
                $insumosParaSincronizar[$insumo['id']] = ['quantidade' => $insumo['quantidade']];
            }

            $composicao->insumos()->sync($insumosParaSincronizar);
        });

        return redirect()->route('composicoes.index')->with('sucesso', 'Composição criada com sucesso!');
    }

    /**
     * Mostra o formulário para editar o recurso especificado.
     */
    public function edit(Composicao $composicao)
    {
        $composicao->load('insumos');
        $insumosDisponiveis = Insumo::orderBy('nome')->get();
        return view('composicoes.edit', compact('composicao', 'insumosDisponiveis'));
    }

    /**
     * Atualiza o recurso especificado.
     */
    public function update(Request $request, Composicao $composicao)
    {
        $dadosValidados = $request->validate([
            'nome' => 'required|string|max:255',
            'unidade_medida' => 'required|string|max:20',
            'insumos' => 'required|array|min:1',
            'insumos.*.id' => 'required|exists:insumos,id_insumo',
            'insumos.*.quantidade' => 'required|numeric|min:0.0001',
        ]);

        DB::transaction(function () use ($dadosValidados, $composicao) {
            $composicao->update([
                'nome' => $dadosValidados['nome'],
                'unidade_medida' => $dadosValidados['unidade_medida'],
            ]);

            $insumosParaSincronizar = [];
            foreach ($dadosValidados['insumos'] as $insumo) {
                $insumosParaSincronizar[$insumo['id']] = ['quantidade' => $insumo['quantidade']];
            }

            $composicao->insumos()->sync($insumosParaSincronizar);
        });

        return redirect()->route('composicoes.index')->with('sucesso', 'Composição atualizada com sucesso!');
    }

    /**
     * Remove o recurso especificado.
     */
    public function destroy(Composicao $composicao)
    {
        $composicao->delete();
        return redirect()->route('composicoes.index')->with('sucesso', 'Composição apagada com sucesso!');
    }
}