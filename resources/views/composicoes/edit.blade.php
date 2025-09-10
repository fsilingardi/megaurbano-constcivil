<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Composição (CPU)') }}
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

                    {{-- Formulário com Alpine.js para gestão dinâmica de insumos --}}
                    <form action="{{ route('composicoes.update', ['composicao' => $composicao->id_composicao]) }}" method="POST"
                          x-data="composicaoForm({
                              insumosIniciais: {{ json_encode($composicao->insumos->map(function($insumo) { return ['id' => $insumo->id_insumo, 'quantidade' => $insumo->pivot->quantidade]; })) }}
                          })">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                            <div>
                                <label for="nome" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nome da Composição:</label>
                                <input type="text" id="nome" name="nome" value="{{ $composicao->nome }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                            <div>
                                <label for="unidade_medida" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Unidade de Medida:</label>
                                <input type="text" id="unidade_medida" name="unidade_medida" value="{{ $composicao->unidade_medida }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required placeholder="Ex: m², m³, un">
                            </div>
                        </div>

                        <hr class="my-4">

                        <h3 class="text-lg font-bold mb-2">Insumos da Composição</h3>
                        <div id="insumos-container">
                            <template x-for="(insumo, index) in insumos" :key="index">
                                <div class="flex items-center space-x-2 mb-2 p-2 border rounded dark:border-gray-600">
                                    <!-- Insumo Select -->
                                    <div class="flex-grow">
                                        <label class="hidden">Insumo</label>
                                        <select :name="'insumos['+index+'][id]'" x-model="insumo.id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                                            <option value="">Selecione um Insumo</option>
                                            @foreach ($insumosDisponiveis as $insumoDisponivel)
                                                <option value="{{ $insumoDisponivel->id_insumo }}">{{ $insumoDisponivel->nome }} ({{ $insumoDisponivel->unidade_medida }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- Quantidade Input -->
                                    <div class="w-1/4">
                                        <label class="hidden">Quantidade</label>
                                        <input type="number" step="0.0001" :name="'insumos['+index+'][quantidade]'" x-model="insumo.quantidade" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" placeholder="Qtd" required>
                                    </div>
                                    <!-- Remove Button -->
                                    <div>
                                        <button type="button" @click="removerInsumo(index)" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">-</button>
                                    </div>
                                </div>
                            </template>
                        </div>
                        
                        <button type="button" @click="adicionarInsumo()" class="mt-2 bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            + Adicionar Insumo
                        </button>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('composicoes.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                                Cancelar
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Salvar Alterações
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function composicaoForm(data) {
            return {
                insumos: data.insumosIniciais || [],
                adicionarInsumo() {
                    this.insumos.push({ id: '', quantidade: '' });
                },
                removerInsumo(index) {
                    this.insumos.splice(index, 1);
                }
            }
        }
    </script>
</x-app-layout>

