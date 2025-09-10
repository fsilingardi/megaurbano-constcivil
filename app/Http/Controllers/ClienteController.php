<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dadosValidados = $request->validate([
            'nome_cliente' => 'required|string|max:255',
            'tipo_pessoa' => 'required|in:Física,Jurídica',
            'cpf_cnpj' => 'required|string|unique:clientes,cpf_cnpj',
            'email' => 'nullable|email',
        ]);

        // Adiciona o user_id do usuário logado
        $dadosValidados['user_id'] = auth()->id();

        Cliente::create($dadosValidados);

        return redirect()->route('clientes.index')->with('sucesso', 'Cliente criado com sucesso!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        $dadosValidados = $request->validate([
            'nome_cliente' => 'required|string|max:255',
            'tipo_pessoa' => 'required|in:Física,Jurídica',
            'cpf_cnpj' => 'required|string|unique:clientes,cpf_cnpj,' . $cliente->id_cliente . ',id_cliente',
            'email' => 'nullable|email',
        ]);

        $cliente->update($dadosValidados);

        return redirect()->route('clientes.index')->with('sucesso', 'Cliente atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index')->with('sucesso', 'Cliente apagado com sucesso!');
    }
}