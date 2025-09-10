<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Cadastrar Nova Obra') }}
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

                    <form action="{{ route('obras.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="id_cliente" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Cliente:</label>
                            <select id="id_cliente" name="id_cliente" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                                <option value="">Selecione um Cliente</option>
                                @foreach ($clientes as $cliente)
                                    <option value="{{ $cliente->id_cliente }}" {{ old('id_cliente') == $cliente->id_cliente ? 'selected' : '' }}>
                                        {{ $cliente->nome_cliente }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="nome_obra" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nome da Obra:</label>
                            <input type="text" id="nome_obra" name="nome_obra" value="{{ old('nome_obra') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label for="endereco_completo" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Endereço Completo:</label>
                                <input type="text" id="endereco_completo" name="endereco_completo" value="{{ old('endereco_completo') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                            <div>
                                <label for="cidade" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Cidade:</label>
                                <input type="text" id="cidade" name="cidade" value="{{ old('cidade') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                            <div>
                                <label for="estado" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Estado (UF):</label>
                                <input type="text" id="estado" name="estado" value="{{ old('estado') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="cep" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">CEP:</label>
                            <input type="text" id="cep" name="cep" value="{{ old('cep') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                        </div>

                        <hr class="my-6">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="area_total_terreno_m2" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Área Total (m²):</label>
                                <input type="number" step="0.01" id="area_total_terreno_m2" name="area_total_terreno_m2" value="{{ old('area_total_terreno_m2') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                             <div>
                                <label for="area_util_terreno_m2" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Área Útil (m²):</label>
                                <input type="number" step="0.01" id="area_util_terreno_m2" name="area_util_terreno_m2" value="{{ old('area_util_terreno_m2') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                        </div>

                         <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="topografia" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Topografia:</label>
                                <select id="topografia" name="topografia" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                                    <option value="Plano" {{ old('topografia') == 'Plano' ? 'selected' : '' }}>Plano</option>
                                    <option value="Aclive" {{ old('topografia') == 'Aclive' ? 'selected' : '' }}>Aclive</option>
                                    <option value="Declive" {{ old('topografia') == 'Declive' ? 'selected' : '' }}>Declive</option>
                                    <option value="Irregular" {{ old('topografia') == 'Irregular' ? 'selected' : '' }}>Irregular</option>
                                </select>
                            </div>
                            <div>
                                <label for="status_obra" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Status da Obra:</label>
                                <select id="status_obra" name="status_obra" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                                    <option value="Em Orçamento" selected>Em Orçamento</option>
                                    <option value="Aprovada">Aprovada</option>
                                    <option value="Em Andamento">Em Andamento</option>
                                    <option value="Pausada">Pausada</option>
                                    <option value="Concluída">Concluída</option>
                                    <option value="Cancelada">Cancelada</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-end mt-4">
                             <a href="{{ route('obras.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                                Voltar
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Salvar Obra
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
