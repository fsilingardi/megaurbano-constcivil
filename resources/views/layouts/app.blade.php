<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-t-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{-- AVISO DE PERÍODO DE TESTE --}}
                @auth
                    @if (Auth::user()->onTrial())
                        @php
                            // Lógica de cálculo corrigida
                            $trialSubscription = Auth::user()->getTrialSubscription();
                            // Usamos ceil() para arredondar para cima, garantindo um número inteiro.
                            // Ex: 6.1 dias restantes será mostrado como 7.
                            $daysRemaining = ceil(now()->floatDiffInDays($trialSubscription->expires_at, false));
                        @endphp
                        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-4">
                            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4" role="alert">
                                <p class="font-bold">Aviso</p>
                                @if ($daysRemaining > 1)
                                    <p>Você está em período de teste. Faltam {{ $daysRemaining }} dias. <a href="{{ route('plans.index') }}" class="font-bold underline">Escolha um plano</a> para não perder o acesso.</p>
                                @elseif ($daysRemaining == 1)
                                     <p>Este é o seu último dia de teste! <a href="{{ route('plans.index') }}" class="font-bold underline">Escolha um plano</a> para garantir o seu acesso.</p>
                                @else
                                    <p>O seu período de teste termina hoje! <a href="{{ route('plans.index') }}" class="font-bold underline">Escolha um plano</a> para não perder o acesso.</p>
                                @endif
                            </div>
                        </div>
                    @endif
                @endauth
                {{-- FIM DO AVISO --}}

                {{ $slot }}
            </main>
        </div>
    </body>
</html>

