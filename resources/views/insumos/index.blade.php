<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Banco de Insumos') }}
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
                        <h3 class="text-lg font-bold">Insumos Cadastrados</h3>
                        <a href="{{ route('insumos.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Cadastrar Novo Insumo
                        </a>
                    </div>
            
                    <table class="min-w-full bg-white dark:bg-gray-800">
                        <thead class="bg-gray-800 dark:bg-gray-900 text-white">
                            <tr>
                                <th class="py-2 px-4">Nome</th>
                                <th class="py-2 px-4">Categoria</th>
                                <th class="py-2 px-4">Unidade</th>
                                <th class="py-2 px-4">Preço Unitário</th>
                                <th class="py-2 px-4">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 dark:text-gray-200">
                            @foreach ($insumos as $insumo)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $insumo->nome }}</td>
                                    <td class="px-4 py-2">{{ $insumo->categoria->nome }}</td>
                                    <td class="px-4 py-2">{{ $insumo->unidade_medida }}</td>
                                    <td class="px-4 py-2">R$ {{ number_format($insumo->preco_unitario, 2, ',', '.') }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('insumos.edit', $insumo) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded">Editar</a>
                                        <form action="{{ route('insumos.destroy', $insumo) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza?');">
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
