<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Obra;
use App\Models\Orcamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Exibe o dashboard com os dados gerenciais.
     */
    public function index()
    {
        // === 1. ALERTAS ===
        $hoje = Carbon::today();
        $orcamentosAVencer = Orcamento::where('status', 'Em Elaboração')
            ->whereBetween('data_validade', [$hoje, $hoje->copy()->addDays(7)])
            ->orderBy('data_validade', 'asc')
            ->get();

        $orcamentosVencidos = Orcamento::where('status', 'Em Elaboração')
            ->where('data_validade', '<', $hoje)
            ->orderBy('data_validade', 'desc')
            ->get();

        // === 2. CARDS DE MÉTRICAS ===
        // LÓGICA CORRIGIDA: Usa a coluna `status_obra` para contar as obras em andamento.
        $contagemObrasAtivas = Obra::where('status_obra', 'Em Andamento')->count();

        $contagemOrcamentosEmElaboracao = Orcamento::where('status', 'Em Elaboração')->count();
        $contagemClientes = Cliente::count();

        // Cálculo do Valor Total de Orçamentos Aprovados
        $orcamentosAprovados = Orcamento::where('status', 'Aprovado')->with('itens')->get();
        $valorTotalAprovado = 0;
        foreach ($orcamentosAprovados as $orcamento) {
            $custoDiretoTotal = 0;
            foreach ($orcamento->itens as $item) {
                $custoDiretoTotal += $item->pivot->custo_unitario_congelado * $item->pivot->quantidade;
            }
            $valorBDI = $custoDiretoTotal * ($orcamento->percentual_bdi / 100);
            $valorTotalAprovado += $custoDiretoTotal + $valorBDI;
        }

        // === 3. DADOS PARA GRÁFICOS ===
        $dadosGraficoStatus = Orcamento::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $dadosGraficoClientes = Cliente::with(['obras.orcamentos' => function ($query) {
                $query->where('status', 'Aprovado')->with('itens');
            }])
            ->get()
            ->mapWithKeys(function ($cliente) {
                $valorTotalCliente = 0;
                foreach ($cliente->obras as $obra) {
                    foreach ($obra->orcamentos as $orcamento) {
                        $custoDireto = 0;
                        foreach ($orcamento->itens as $item) {
                            $custoDireto += $item->pivot->custo_unitario_congelado * $item->pivot->quantidade;
                        }
                        $valorBDI = $custoDireto * ($orcamento->percentual_bdi / 100);
                        $valorTotalCliente += $custoDireto + $valorBDI;
                    }
                }
                return [$cliente->nome_cliente => $valorTotalCliente];
            })
            ->filter(function ($valor) {
                return $valor > 0;
            });


        // === 4. LISTA DE OBRAS ATIVAS ===
        // LÓGICA CORRIGIDA: Busca obras usando a coluna `status_obra`.
        $obrasAtivas = Obra::where('status_obra', 'Em Andamento')
            ->with('cliente')
            ->orderBy(function ($query) {
                $query->select('nome_cliente')
                      ->from('clientes')
                      ->whereColumn('clientes.id_cliente', 'obras.id_cliente')
                      ->limit(1);
            })
            ->get();


        return view('dashboard', compact(
            'orcamentosAVencer',
            'orcamentosVencidos',
            'contagemObrasAtivas',
            'valorTotalAprovado',
            'contagemOrcamentosEmElaboracao',
            'contagemClientes',
            'dadosGraficoStatus',
            'dadosGraficoClientes',
            'obrasAtivas'
        ));
    }
}