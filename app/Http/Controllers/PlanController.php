<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Busca todos os planos ativos para mostrar na vitrine
        $plans = Plan::where('is_active', true)->orderBy('duration_in_months')->get();

        return view('plans.index', ['plans' => $plans]);
    }
}

