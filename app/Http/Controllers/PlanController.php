<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * Exibe a página com a lista de planos de assinatura disponíveis.
     */
    public function index()
    {
        // Busca todos os planos cadastrados no banco de dados
        $plans = Plan::all();

        // Retorna a view, passando os planos para ela
        return view('plans.index', compact('plans'));
    }
}