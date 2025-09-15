<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Nossos Planos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-10 text-gray-900 dark:text-gray-100">

                    @if(session('erro'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            {{ session('erro') }}
                        </div>
                    @endif

                    <div class="text-center mb-10">
                        <h1 class="text-4xl font-bold tracking-tight">Planos e Preços</h1>
                        <p class="mt-3 text-lg text-gray-400">Escolha o plano ideal para destravar o potencial da sua gestão de obras.</p>
                    </div>

                    {{-- Seção dos Planos --}}
                    @if($plans->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                            @foreach($plans as $plan)
                                {{-- Apenas exibe o plano se ele estiver ativo --}}
                                @if($plan->is_active)
                                <div class="border border-gray-700 rounded-lg p-8 flex flex-col hover:border-blue-500 transition-all duration-300">
                                    <h3 class="text-2xl font-bold">{{ $plan->name }}</h3>
                                    <p class="mt-2 text-gray-400">{{ $plan->description }}</p>

                                    <div class="mt-6">
                                        <span class="text-5xl font-extrabold">R$ {{ number_format($plan->price_monthly, 2, ',', '.') }}</span>
                                        <span class="text-lg font-medium text-gray-400">/mês</span>
                                        @if($plan->duration_in_months >= 12)
                                            <p class="text-sm text-blue-400">(Cobrança Anual)</p>
                                        @endif
                                    </div>

                                    <ul class="mt-6 space-y-3 text-gray-300 flex-grow">
                                        <li class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            <span>Orçamentos Ilimitados</span>
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            <span>Gestão de Obras</span>
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            <span>Suporte via E-mail</span>
                                        </li>
                                    </ul>

                                    {{-- Botão "Assinar Agora" agora aponta para a rota de pagamento --}}
                                    <a href="{{ route('payment.subscribe', $plan) }}" class="mt-8 block w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-semibold py-3 rounded-lg transition-colors">
                                        Assinar Agora
                                    </a>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <p class="text-center">Nenhum plano disponível no momento.</p>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>