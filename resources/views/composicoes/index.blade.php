<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Lista de Composições (CPU)') }}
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
                        <h3 class="text-lg font-bold">Composições Cadastradas</h3>
                        <a href="{{ route('composicoes.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Cadastrar Nova Composição
                        </a>
                    </div>
            
                    <table class="min-w-full bg-white dark:bg-gray-800">
                        <thead class="bg-gray-800 dark:bg-gray-900 text-white">
                            <tr>
                                <th class="py-2 px-4 text-left">Nome da Composição</th>
                                <th class="py-2 px-4 text-left">Unidade</th>
                                <th class="py-2 px-4 text-left">Valor Unitário</th>
                                <th class="py-2 px-4 text-left">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 dark:text-gray-200">
                            @foreach ($composicoes as $composicao)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $composicao->nome }}</td>
                                    <td class="px-4 py-2">{{ $composicao->unidade_medida }}</td>
                                    <td class="px-4 py-2">R$ {{ number_format($composicao->custo_unitario_calculado, 2, ',', '.') }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('composicoes.edit', ['composicao' => $composicao->id_composicao]) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded">Editar</a>
                                        <form action="{{ route('composicoes.destroy', ['composicao' => $composicao->id_composicao]) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza que deseja apagar?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded">Apagar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

