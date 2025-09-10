<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detalhes do Orçamento: ') }} {{ $orcamento->nome }}
            </h2>
            <a href="{{ route('orcamentos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Voltar para a Lista
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- BARRA DE AÇÕES --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">Ações do Orçamento</h3>
                    <div class="flex flex-wrap items-center gap-2">
                        {{-- Ações para Orçamento "Em Elaboração" --}}
                        @if ($orcamento->status == 'Em Elaboração')
                            <form action="{{ route('orcamentos.updateStatus', $orcamento) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Reprovado">
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-300">Reprovar</button>
                            </form>
                            <form action="{{ route('orcamentos.updateStatus', $orcamento) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Aprovado">
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-300">Aprovar Orçamento</button>
                            </form>
                        @endif

                        {{-- Ações para Orçamento "Aprovado" --}}
                        @if ($orcamento->status == 'Aprovado')
                             <form action="{{ route('orcamentos.updateStatus', $orcamento) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Em Elaboração">
                                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded transition duration-300" title="Retorna o orçamento ao status inicial para edição.">Reverter p/ Elaboração</button>
                            </form>
                             <form action="{{ route('orcamentos.updateStatus', $orcamento) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Pausado">
                                <button type="submit" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded transition duration-300">Pausar</button>
                            </form>
                             <form action="{{ route('orcamentos.updateStatus', $orcamento) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Concluído">
                                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded transition duration-300">Concluir</button>
                            </form>
                            <form action="{{ route('orcamentos.updateStatus', $orcamento) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Cancelado">
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-300">Cancelar</button>
                            </form>
                        @endif

                        {{-- Botão para Gerar PDF (aparece para qualquer status) --}}
                        <a href="{{ route('orcamentos.pdf', $orcamento) }}" target="_blank" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded transition duration-300">
                            🖨️ Gerar PDF
                        </a>
                    </div>
                </div>
            </div>


            <!-- Card de Informações Gerais -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2 border-gray-600">Informações Gerais</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p><strong>Nº Orçamento:</strong> {{ $orcamento->id_orcamento }}</p>
                            <p><strong>Obra:</strong> {{ $orcamento->obra->nome_obra }}</p>
                            <p><strong>Cliente:</strong> {{ $orcamento->obra->cliente->nome_cliente ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p><strong>Status Orçamento:</strong>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $orcamento->status }}
                                </span>
                            </p>
                            <p><strong>Status Obra:</strong>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    {{ $orcamento->obra->status_obra }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <p><strong>Data de Validade:</strong> {{ $orcamento->data_validade->format('d/m/Y') }}</p>
                            <p><strong>Data de Criação:</strong> {{ $orcamento->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card da Lista de Itens -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Itens do Orçamento</h3>
                        @if ($orcamento->status == 'Em Elaboração')
                            <a href="{{ route('orcamentos.edit', $orcamento) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                Editar Itens
                            </a>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-900 text-white">
                                <tr>
                                    <th class="py-2 px-4 text-left">Item (Composição)</th>
                                    <th class="py-2 px-4 text-center">Unidade</th>
                                    <th class="py-2 px-4 text-right">Quantidade</th>
                                    <th class="py-2 px-4 text-right">Custo Unitário (Congelado)</th>
                                    <th class="py-2 px-4 text-right">Custo Total</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700 dark:text-gray-200">
                                @forelse ($orcamento->itens as $item)
                                    <tr class="border-t border-gray-700">
                                        <td class="px-4 py-2">{{ $item->nome }}</td>
                                        <td class="px-4 py-2 text-center">{{ $item->unidade_medida }}</td>
                                        <td class="px-4 py-2 text-right">{{ number_format($item->pivot->quantidade, 2, ',', '.') }}</td>
                                        <td class="px-4 py-2 text-right">R$ {{ number_format($item->pivot->custo_unitario_congelado, 2, ',', '.') }}</td>
                                        <td class="px-4 py-2 text-right font-bold">R$ {{ number_format($item->custo_total_item, 2, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">Nenhum item adicionado a este orçamento.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Card do Resumo Financeiro -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2 border-gray-600">Resumo Financeiro</h3>
                    <div class="flex justify-end">
                        <div class="w-full md:w-1/3">
                            <div class="flex justify-between py-2 border-b border-gray-700">
                                <span>Custo Direto Total:</span>
                                <span class="font-semibold">R$ {{ number_format($custoDiretoTotal, 2, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-gray-700">
                                <span>BDI ({{ number_format($orcamento->percentual_bdi, 2, ',', '.') }}%):</span>
                                <span class="font-semibold">R$ {{ number_format($valorBDI, 2, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between py-2 text-xl font-bold bg-gray-700 p-2 rounded mt-2">
                                <span>PREÇO FINAL DE VENDA:</span>
                                <span>R$ {{ number_format($precoVendaFinal, 2, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>