<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Criar Nova Composição') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100" x-data="composicaoForm()">
                    
                    <form action="{{ route('composicoes.store') }}" method="POST">
                        @csrf
                        {{-- DADOS GERAIS DA COMPOSIÇÃO --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="nome" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nome da Composição</label>
                                <input type="text" name="nome" id="nome" class="form-input rounded-md shadow-sm mt-1 block w-full dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                            <div>
                                <label for="unidade_medida" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Unidade de Medida</label>
                                <input type="text" name="unidade_medida" id="unidade_medida" placeholder="Ex: m², m³, un" class="form-input rounded-md shadow-sm mt-1 block w-full dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                        </div>

                        <hr class="my-6">

                        {{-- LISTA DE INSUMOS DA COMPOSIÇÃO --}}
                        <h3 class="text-lg font-bold mb-4">Insumos da Composição</h3>
                        <template x-for="(insumo, index) in insumosSelecionados" :key="index">
                            <div class="grid grid-cols-1 md:grid-cols-10 gap-4 mb-2 items-end">
                                <!-- Campo Select do Insumo -->
                                <div class="md:col-span-6">
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Insumo</label>
                                    <select :name="'insumos['+index+'][id]'" class="form-select rounded-md shadow-sm mt-1 block w-full dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                                        <option value="">Selecione um insumo...</option>
                                        @foreach($insumos as $insumo)
                                            <option value="{{ $insumo->id_insumo }}">{{ $insumo->nome }} ({{ $insumo->unidade_medida }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- Campo Quantidade -->
                                <div class="md:col-span-3">
                                    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Quantidade</label>
                                    <input type="number" :name="'insumos['+index+'][quantidade]'" step="0.0001" class="form-input rounded-md shadow-sm mt-1 block w-full dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                                </div>
                                <!-- Botão Remover -->
                                <div class="md:col-span-1">
                                    <button type="button" @click="removerInsumo(index)" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded w-full">X</button>
                                </div>
                            </div>
                        </template>

                        <button type="button" @click="adicionarInsumo()" class="mt-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            + Adicionar Insumo
                        </button>
                        
                        {{-- BOTÕES DE AÇÃO --}}
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('composicoes.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                                Voltar
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Salvar Composição
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        function composicaoForm() {
            return {
                insumosSelecionados: [{}],
                adicionarInsumo() {
                    this.insumosSelecionados.push({});
                },
                removerInsumo(index) {
                    this.insumosSelecionados.splice(index, 1);
                }
            }
        }
    </script>
</x-app-layout>
