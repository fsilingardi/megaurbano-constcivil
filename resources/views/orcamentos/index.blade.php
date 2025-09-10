<x-app-layout>
    <x-slot name="header">
        {{-- ESTE É O CABEÇALHO CORRETO PARA A PÁGINA DE LISTAGEM --}}
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Lista de Orçamentos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if(session('sucesso'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            {{ session('sucesso') }}
                        </div>
                    @endif

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Orçamentos Cadastrados</h3>
                        <a href="{{ route('orcamentos.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Criar Novo Orçamento
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white dark:bg-gray-800">
                            <thead class="bg-gray-900 text-white">
                                <tr>
                                    <th class="py-2 px-4 text-left">Nº</th>
                                    <th class="py-2 px-4 text-left">Nome do Orçamento</th>
                                    <th class="py-2 px-4 text-left">Obra</th>
                                    <th class="py-2 px-4 text-center">Data Validade</th>
                                    <th class="py-2 px-4 text-center">Status</th>
                                    <th class="py-2 px-4 text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700 dark:text-gray-200">
                                @forelse ($orcamentos as $orcamento)
                                    <tr class="border-t border-gray-700 hover:bg-gray-700">
                                        <td class="px-4 py-2 font-mono">{{ $orcamento->id_orcamento }}</td>
                                        <td class="px-4 py-2">{{ $orcamento->nome }}</td>
                                        <td class="px-4 py-2">{{ $orcamento->obra->nome_obra ?? 'Obra não encontrada' }}</td>
                                        <td class="px-4 py-2 text-center">{{ $orcamento->data_validade->format('d/m/Y') }}</td>
                                        <td class="px-4 py-2 text-center">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                {{ $orcamento->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 text-center whitespace-nowrap">
                                            <a href="{{ route('orcamentos.show', $orcamento) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                                                Ver
                                            </a>
                                            <a href="{{ route('orcamentos.edit', $orcamento) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded text-sm">
                                                Editar
                                            </a>
                                            <form action="{{ route('orcamentos.destroy', $orcamento) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza que deseja apagar este orçamento?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm">Apagar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">Nenhum orçamento cadastrado ainda.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
