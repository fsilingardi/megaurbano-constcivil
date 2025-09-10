<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Nossos Planos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Exibe a mensagem de erro se a assinatura expirou --}}
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Acesso negado!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold text-center mb-8">Escolha o plano ideal para a sua empresa</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        
                        @foreach ($plans as $plan)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6 flex flex-col">
                                <h4 class="text-xl font-bold text-center">{{ $plan->name }}</h4>
                                <p class="text-center text-gray-500 dark:text-gray-400 mt-2 h-16">{{ $plan->description }}</p>
                                
                                <div class="text-center my-8">
                                    @php
                                        // Lógica de cálculo do preço
                                        $totalPrice = $plan->price_monthly * $plan->duration_in_months;
                                        $discountAmount = $totalPrice * ($plan->discount_percentage / 100);
                                        $finalPrice = $totalPrice - $discountAmount;
                                        $monthlyEquivalent = $finalPrice / $plan->duration_in_months;
                                    @endphp
                                    <span class="text-4xl font-extrabold">R$ {{ number_format($monthlyEquivalent, 2, ',', '.') }}</span>
                                    <span class="text-base font-medium text-gray-500 dark:text-gray-400">/mês</span>
                                    @if ($plan->discount_percentage > 0)
                                        <p class="text-sm text-center text-gray-500 dark:text-gray-400 mt-2">
                                            Cobrado R$ {{ number_format($finalPrice, 2, ',', '.') }} a cada {{ $plan->duration_in_months }} meses.
                                            <span class="font-bold text-green-500">Poupe {{ $plan->discount_percentage }}%!</span>
                                        </p>
                                    @endif
                                </div>

                                <div class="flex-grow"></div> {{-- Empurra o botão para baixo --}}
                                
                                <a href="#" class="mt-auto block w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">
                                    Contratar {{ $plan->name }}
                                </a>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
