<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ObraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $obras = Obra::all();
        return view('obras.index', compact('obras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::all();
        return view('obras.create', compact('clientes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dadosValidados = $request->validate([
            'id_cliente' => 'required|exists:clientes,id_cliente',
            'nome_obra' => 'required|string|max:255',
            'endereco_completo' => 'required|string',
            'cidade' => 'required|string',
            'estado' => 'required|string|max:2',
            'cep' => 'required|string',
            'status_obra' => 'required',
            'area_total_terreno_m2' => 'required|numeric|min:0',
            'area_util_terreno_m2' => 'required|numeric|min:0',
            'topografia' => 'required|string',
        ]);

        // Adiciona o user_id do usuário logado
        $dadosValidados['user_id'] = auth()->id();

        Obra::create($dadosValidados);

        return redirect()->route('obras.index')->with('sucesso', 'Obra cadastrada com sucesso!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Obra $obra)
    {
        $clientes = Cliente::all();
        return view('obras.edit', compact('obra', 'clientes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Obra $obra)
    {
        $dadosValidados = $request->validate([
            'id_cliente' => 'required|exists:clientes,id_cliente',
            'nome_obra' => 'required|string|max:255',
            'endereco_completo' => 'required|string',
            'cidade' => 'required|string',
            'estado' => 'required|string|max:2',
            'cep' => 'required|string',
            'status_obra' => 'required',
            'area_total_terreno_m2' => 'required|numeric|min:0',
            'area_util_terreno_m2' => 'required|numeric|min:0',
            'topografia' => 'required|string',
        ]);

        $obra->update($dadosValidados);

        return redirect()->route('obras.index')->with('sucesso', 'Obra atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Obra $obra)
    {
        $obra->delete();
        return redirect()->route('obras.index')->with('sucesso', 'Obra apagada com sucesso!');
    }
}
