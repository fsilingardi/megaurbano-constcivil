<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Obra') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <strong>Ops!</strong> Ocorreram alguns erros.<br><br>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('obras.update', $obra) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="id_cliente" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Cliente:</label>
                            <select id="id_cliente" name="id_cliente" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                                <option value="">Selecione um Cliente</option>
                                @foreach ($clientes as $cliente)
                                    <option value="{{ $cliente->id_cliente }}" @if($obra->id_cliente == $cliente->id_cliente) selected @endif>
                                        {{ $cliente->nome_cliente }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="nome_obra" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nome da Obra:</label>
                            <input type="text" id="nome_obra" name="nome_obra" value="{{ $obra->nome_obra }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                           <div>
                                <label for="endereco_completo" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Endereço Completo:</label>
                                <input type="text" id="endereco_completo" name="endereco_completo" value="{{ $obra->endereco_completo }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                            <div>
                                <label for="cidade" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Cidade:</label>
                                <input type="text" id="cidade" name="cidade" value="{{ $obra->cidade }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                            <div>
                                <label for="estado" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Estado (UF):</label>
                                <input type="text" id="estado" name="estado" value="{{ $obra->estado }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="cep" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">CEP:</label>
                            <input type="text" id="cep" name="cep" value="{{ $obra->cep }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                        </div>

                        <hr class="my-6">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="area_total_terreno_m2" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Área Total (m²):</label>
                                <input type="number" step="0.01" id="area_total_terreno_m2" name="area_total_terreno_m2" value="{{ $obra->area_total_terreno_m2 }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                            <div>
                                <label for="area_util_terreno_m2" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Área Útil (m²):</label>
                                <input type="number" step="0.01" id="area_util_terreno_m2" name="area_util_terreno_m2" value="{{ $obra->area_util_terreno_m2 }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="topografia" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Topografia:</label>
                                <select id="topografia" name="topografia" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                                    <option value="Plano" @if($obra->topografia == 'Plano') selected @endif>Plano</option>
                                    <option value="Aclive" @if($obra->topografia == 'Aclive') selected @endif>Aclive</option>
                                    <option value="Declive" @if($obra->topografia == 'Declive') selected @endif>Declive</option>
                                    <option value="Irregular" @if($obra->topografia == 'Irregular') selected @endif>Irregular</option>
                                </select>
                            </div>
                            <div>
                                <label for="status_obra" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Status da Obra:</label>
                                <select id="status_obra" name="status_obra" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                                    <option value="Em Orçamento" @if($obra->status_obra == 'Em Orçamento') selected @endif>Em Orçamento</option>
                                    <option value="Aprovada" @if($obra->status_obra == 'Aprovada') selected @endif>Aprovada</option>
                                    <option value="Em Andamento" @if($obra->status_obra == 'Em Andamento') selected @endif>Em Andamento</option>
                                    <option value="Pausada" @if($obra->status_obra == 'Pausada') selected @endif>Pausada</option>
                                    <option value="Concluída" @if($obra->status_obra == 'Concluída') selected @endif>Concluída</option>
                                    <option value="Cancelada" @if($obra->status_obra == 'Cancelada') selected @endif>Cancelada</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('obras.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                                Cancelar
                            </a>
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Salvar Alterações
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
