<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan; // Importamos o nosso Model de Planos
use App\Models\Subscription; // Importamos o nosso Model de Inscrições
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Carbon\Carbon; // Importamos a biblioteca para manipular datas

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // --- NOSSA NOVA LÓGICA DE TRIAL ---
        // 1. Encontrar o plano de trial que criámos no banco
        $trialPlan = Plan::where('name', 'Plano Trial')->first();

        // 2. Se o plano existir, criar a inscrição
        if ($trialPlan) {
            Subscription::create([
                'id_user' => $user->id,
                'id_plan' => $trialPlan->id_plan,
                'starts_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addDays(15), // Duração do trial: 15 dias
                'status' => 'trialing',
            ]);
        }
        // --- FIM DA LÓGICA DE TRIAL ---

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}

