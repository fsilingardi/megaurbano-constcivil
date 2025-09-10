<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\CategoriaInsumo;
use Illuminate\Http\Request;

class InsumoController extends Controller
{
    /**
     * Exibe uma lista do recurso.
     */
    public function index()
    {
        $insumos = Insumo::with('categoria')->get();
        return view('insumos.index', compact('insumos'));
    }

    /**
     * Mostra o formulário para criar um novo recurso.
     */
    public function create()
    {
        $categorias = CategoriaInsumo::orderBy('nome')->get();
        return view('insumos.create', compact('categorias'));
    }

    /**
     * Armazena um novo recurso.
     */
    public function store(Request $request)
    {
        $dadosValidados = $request->validate([
            'id_categoria_insumo' => 'required|exists:categorias_insumos,id_categoria_insumo',
            'nome' => 'required|string|max:255',
            'unidade_medida' => 'required|string|max:20',
            'preco_unitario' => 'required|numeric|min:0',
        ]);

        // Adiciona o user_id do usuário logado
        $dadosValidados['user_id'] = auth()->id();

        Insumo::create($dadosValidados);

        return redirect()->route('insumos.index')->with('sucesso', 'Insumo criado com sucesso!');
    }

    /**
     * Mostra o formulário para editar o recurso especificado.
     */
    public function edit(Insumo $insumo)
    {
        $categorias = CategoriaInsumo::orderBy('nome')->get();
        return view('insumos.edit', compact('insumo', 'categorias'));
    }

    /**
     * Atualiza o recurso especificado.
     */
    public function update(Request $request, Insumo $insumo)
    {
        $dadosValidados = $request->validate([
            'id_categoria_insumo' => 'required|exists:categorias_insumos,id_categoria_insumo',
            'nome' => 'required|string|max:255',
            'unidade_medida' => 'required|string|max:20',
            'preco_unitario' => 'required|numeric|min:0',
        ]);

        $insumo->update($dadosValidados);

        return redirect()->route('insumos.index')->with('sucesso', 'Insumo atualizado com sucesso!');
    }

    /**
     * Remove o recurso especificado.
     */
    public function destroy(Insumo $insumo)
    {
        $insumo->delete();
        return redirect()->route('insumos.index')->with('sucesso', 'Insumo apagado com sucesso!');
    }
}

