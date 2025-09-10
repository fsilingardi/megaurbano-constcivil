<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Orçamento: ') }} {{ $orcamento->nome }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- O x-data agora chama o componente que será definido no script abaixo --}}
                    <form action="{{ route('orcamentos.update', $orcamento) }}" method="POST" x-data="orcamentoFormComponent">
                        @csrf
                        @method('PUT')

                        {{-- BLOCO PARA EXIBIR ERROS DE VALIDAÇÃO --}}
                        @if ($errors->any())
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                                <strong>Ops!</strong> Verifique os erros abaixo.<br><br>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- DADOS GERAIS DO ORÇAMENTO --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
                            <div class="md:col-span-3">
                                <label for="nome" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nome do Orçamento</label>
                                <input type="text" name="nome" id="nome" value="{{ old('nome', $orcamento->nome) }}" class="form-input rounded-md shadow-sm mt-1 block w-full dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                            <div>
                                <label for="id_obra" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Obra Vinculada</label>
                                <select name="id_obra" id="id_obra" class="form-select rounded-md shadow-sm mt-1 block w-full dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                                   @foreach($obras as $obra)
                                       <option value="{{ $obra->id_obra }}" {{ old('id_obra', $orcamento->id_obra) == $obra->id_obra ? 'selected' : '' }}>{{ $obra->nome_obra }}</option>
                                   @endforeach
                                </select>
                           </div>
                            <div>
                                <label for="percentual_bdi" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Percentual BDI (%)</label>
                                <input type="number" name="percentual_bdi" id="percentual_bdi" step="0.01" value="{{ old('percentual_bdi', $orcamento->percentual_bdi) }}" class="form-input rounded-md shadow-sm mt-1 block w-full dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                            <div>
                                <label for="data_validade" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Data de Validade</label>
                                <input type="date" name="data_validade" id="data_validade" value="{{ old('data_validade', $orcamento->data_validade->format('Y-m-d')) }}" class="form-input rounded-md shadow-sm mt-1 block w-full dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600" required>
                            </div>
                        </div>


                        <hr class="my-6 border-gray-600">

                        {{-- ITENS DO ORÇAMENTO --}}
                        <h3 class="text-lg font-bold mb-4">Itens do Orçamento</h3>
                        <div class="space-y-3">
                            <template x-for="(item, index) in itens" :key="index">
                                <div class="grid grid-cols-1 md:grid-cols-10 gap-4 p-3 bg-gray-700/50 rounded-lg items-end">
                                    <div class="md:col-span-6">
                                        <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Serviço (Composição)</label>
                                        <select :name="'itens['+index+'][id_composicao]'" x-model="item.id_composicao" class="form-select rounded-md shadow-sm mt-1 block w-full dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600" required>
                                            <option value="">Selecione um serviço...</option>
                                            @foreach($composicoesDisponiveis as $composicao)
                                                <option value="{{ $composicao->id_composicao }}">{{ $composicao->nome }} ({{ $composicao->unidade_medida }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Quantidade</label>
                                        <input type="number" :name="'itens['+index+'][quantidade]'" x-model="item.quantidade" step="0.01" min="0.01" class="form-input rounded-md shadow-sm mt-1 block w-full dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600" required>
                                    </div>
                                    <div class="md:col-span-1">
                                        <button type="button" @click="removerItem(index)" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded w-full">X</button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <button type="button" @click="adicionarItem()" class="mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            + Adicionar Item
                        </button>

                        {{-- BOTÕES DE AÇÃO --}}
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('orcamentos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                                Cancelar
                            </a>
                            <button type="submit" class="bg-green-600 hover:bg-green-800 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Salvar Alterações
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT CORRIGIDO --}}
    <script>
        // Primeiro, definimos os dados iniciais que vêm do PHP em uma variável JavaScript.
        const initialOrcamentoItens = @json($orcamento->itens->map(function($item) {
            return ['id_composicao' => (int) $item->id_composicao, 'quantidade' => (float) $item->pivot->quantidade];
        })->values());

        // Agora, registramos o componente Alpine de uma forma mais robusta e segura.
        document.addEventListener('alpine:init', () => {
            Alpine.data('orcamentoFormComponent', () => ({
                // Inicia a variável 'itens' com os dados do orçamento ou com um item vazio se não houver nenhum.
                itens: initialOrcamentoItens.length > 0 ? initialOrcamentoItens : [{ id_composicao: '', quantidade: '' }],
                
                // Função para adicionar um novo item à lista.
                adicionarItem() {
                    this.itens.push({ id_composicao: '', quantidade: '' });
                },
                
                // Função para remover um item da lista.
                removerItem(index) {
                    // Só permite remover se houver mais de um item.
                    if (this.itens.length > 1) {
                        this.itens.splice(index, 1);
                    }
                }
            }));
        });
    </script>
</x-app-layout>

