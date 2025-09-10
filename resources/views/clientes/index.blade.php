<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Lista de Clientes') }}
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
                        <h3 class="text-lg font-bold">Clientes Cadastrados</h3>
                        <a href="{{ route('clientes.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Cadastrar Novo Cliente
                        </a>
                    </div>
            
                    <table class="min-w-full bg-white dark:bg-gray-800">
                        <thead class="bg-gray-800 dark:bg-gray-900 text-white">
                            <tr>
                                <th class="py-2 px-4">Nome</th>
                                <th class="py-2 px-4">CPF/CNPJ</th>
                                <th class="py-2 px-4">Email</th>
                                <th class="py-2 px-4">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 dark:text-gray-200">
                            @foreach ($clientes as $cliente)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $cliente->nome_cliente }}</td>
                                    <td class="px-4 py-2">{{ $cliente->cpf_cnpj }}</td>
                                    <td class="px-4 py-2">{{ $cliente->email }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('clientes.edit', $cliente) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded">Editar</a>
                                        <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza?');">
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