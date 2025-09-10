<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- 1. SEÇÃO DE ATALHOS RÁPIDOS --}}
                    <div class="mb-6">
                        <h3 class="text-lg font-bold mb-3">Ações Rápidas</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <a href="{{ route('orcamentos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded text-center transition duration-300">
                                + Novo Orçamento
                            </a>
                            <a href="{{ route('obras.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded text-center transition duration-300">
                                + Nova Obra
                            </a>
                            <a href="{{ route('clientes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded text-center transition duration-300">
                                + Novo Cliente
                            </a>
                             <a href="{{ route('insumos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded text-center transition duration-300">
                                + Novo Insumo
                            </a>
                        </div>
                    </div>

                    <hr class="border-gray-600 my-6">

                    {{-- 2. SEÇÃO DE ALERTAS --}}
                    @if($orcamentosVencidos->isNotEmpty() || $orcamentosAVencer->isNotEmpty())
                    <div class="mb-6">
                        <h3 class="text-lg font-bold mb-3">Alertas de Orçamentos</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Alerta de Vencidos -->
                            @if($orcamentosVencidos->isNotEmpty())
                            <div class="bg-red-800/50 border border-red-700 p-4 rounded-lg">
                                <h4 class="font-bold text-red-400">Vencidos ({{ $orcamentosVencidos->count() }})</h4>
                                <ul class="list-disc list-inside mt-2 text-sm space-y-2">
                                    @foreach($orcamentosVencidos as $orcamento)
                                    <li><a href="{{ route('orcamentos.show', $orcamento) }}" class="hover:underline">{{$orcamento->nome}} - Venceu em {{$orcamento->data_validade->format('d/m/Y')}}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                             <!-- Alerta a Vencer -->
                             @if($orcamentosAVencer->isNotEmpty())
                             <div class="bg-yellow-800/50 border border-yellow-700 p-4 rounded-lg">
                                <h4 class="font-bold text-yellow-400">A Vencer ({{ $orcamentosAVencer->count() }})</h4>
                                <ul class="list-disc list-inside mt-2 text-sm space-y-2">
                                    @foreach($orcamentosAVencer as $orcamento)
                                    <li class="flex justify-between items-center">
                                        <a href="{{ route('orcamentos.show', $orcamento) }}" class="hover:underline">{{$orcamento->nome}} - Vence em {{$orcamento->data_validade->format('d/m/Y')}}</a>
                                        <form action="{{ route('orcamentos.updateStatus', $orcamento) }}" method="POST" class="inline-block ml-4">
                                            @csrf
                                            <input type="hidden" name="status" value="Aprovado">
                                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-1 px-2 rounded transition duration-300">
                                                Aprovar
                                            </button>
                                        </form>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                    </div>
                    <hr class="border-gray-600 my-6">
                    @endif


                    {{-- 3. SEÇÃO DE MÉTRICAS (CARDS) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                        <div class="bg-gray-700 p-6 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-400">Valor Total Aprovado</h4>
                            <p class="text-3xl font-bold mt-2">R$ {{ number_format($valorTotalAprovado, 2, ',', '.') }}</p>
                        </div>
                        <div class="bg-gray-700 p-6 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-400">Orçamentos em Elaboração</h4>
                            <p class="text-3xl font-bold mt-2">{{ $contagemOrcamentosEmElaboracao }}</p>
                        </div>
                        <div class="bg-gray-700 p-6 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-400">Obras em Andamento</h4>
                            <p class="text-3xl font-bold mt-2">{{ $contagemObrasAtivas }}</p>
                        </div>
                        <div class="bg-gray-700 p-6 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-400">Total de Clientes</h4>
                            <p class="text-3xl font-bold mt-2">{{ $contagemClientes }}</p>
                        </div>
                    </div>

                    {{-- 4. SEÇÃO DE GRÁFICOS --}}
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <div class="bg-gray-700 p-6 rounded-lg">
                            <h3 class="font-bold mb-4">Orçamentos por Status</h3>
                            <canvas id="graficoStatus"></canvas>
                        </div>
                         <div class="bg-gray-700 p-6 rounded-lg">
                            <h3 class="font-bold mb-4">Valor Aprovado por Cliente</h3>
                             <canvas id="graficoClientes"></canvas>
                        </div>
                    </div>

                    {{-- 5. LISTA DE OBRAS ATIVAS --}}
                     <div class="bg-gray-700 p-6 rounded-lg">
                        <h3 class="font-bold mb-4">Obras em Andamento</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr>
                                        <th class="text-left py-2 px-3">Nome da Obra</th>
                                        <th class="text-left py-2 px-3">Cliente</th>
                                        <th class="text-left py-2 px-3">Data de Início Prevista</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($obrasAtivas as $obra)
                                    <tr class="border-b border-gray-600 hover:bg-gray-600/50">
                                        <td class="py-2 px-3">{{ $obra->nome_obra }}</td>
                                        <td class="py-2 px-3">{{ $obra->cliente->nome_cliente ?? 'N/A' }}</td>
                                        <td class="py-2 px-3">{{ $obra->data_inicio_prevista ? \Carbon\Carbon::parse($obra->data_inicio_prevista)->format('d/m/Y') : 'Não definida' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4">Nenhuma obra em andamento no momento.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPTS PARA OS GRÁFICOS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Dados para o Gráfico de Status (passados pelo Controller)
            const dadosStatus = @json($dadosGraficoStatus ?? []);
            const labelsStatus = Object.keys(dadosStatus);
            const valoresStatus = Object.values(dadosStatus);

            // Dados para o Gráfico de Clientes (passados pelo Controller)
            const dadosClientes = @json($dadosGraficoClientes ?? []);
            const labelsClientes = Object.keys(dadosClientes);
            const valoresClientes = Object.values(dadosClientes);

            // Cores pré-definidas para os gráficos
            const backgroundColors = [
                'rgba(54, 162, 235, 0.6)', 'rgba(255, 206, 86, 0.6)',
                'rgba(75, 192, 192, 0.6)', 'rgba(153, 102, 255, 0.6)',
                'rgba(255, 99, 132, 0.6)', 'rgba(255, 159, 64, 0.6)'
            ];

            // --- INICIALIZAÇÃO DO GRÁFICO 1 ---
            if (labelsStatus.length > 0) {
                const ctxStatus = document.getElementById('graficoStatus').getContext('2d');
                new Chart(ctxStatus, {
                    type: 'pie', data: {
                        labels: labelsStatus,
                        datasets: [{
                            label: 'Orçamentos por Status',
                            data: valoresStatus,
                            backgroundColor: backgroundColors,
                            borderColor: backgroundColors.map(color => color.replace('0.6', '1')),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'top', labels: { color: '#fff' } }
                        }
                    }
                });
            }

            // --- INICIALIZAÇÃO DO GRÁFICO 2 ---
            if (labelsClientes.length > 0) {
                 const ctxClientes = document.getElementById('graficoClientes').getContext('2d');
                 new Chart(ctxClientes, {
                    type: 'pie', data: {
                        labels: labelsClientes,
                        datasets: [{
                            label: 'Valor Aprovado por Cliente',
                            data: valoresClientes,
                            backgroundColor: backgroundColors,
                            borderColor: backgroundColors.map(color => color.replace('0.6', '1')),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'top', labels: { color: '#fff' } },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let label = context.label || '';
                                        if (label) { label += ': '; }
                                        if (context.parsed !== null) {
                                            label += new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(context.parsed);
                                        }
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>

