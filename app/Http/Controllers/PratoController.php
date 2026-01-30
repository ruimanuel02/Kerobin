<?php

namespace App\Http\Controllers;

use App\Models\Prato;
use App\Models\Alimento;
use Illuminate\Http\Request;

class PratoController extends Controller
{
    /**
     * Lista todos os pratos
     * GET /pratos
     */
    public function index()
    {
        $pratos = Prato::with('alimento')->get();
        return view('pratos.index', compact('pratos'));
    }

    /**
     * Mostra formulário de criação
     * GET /pratos/create
     */
    public function create()
    {
        $alimentos = Alimento::all();
        return view('pratos.create', compact('alimentos'));
    }

    /**
     * Guarda novo prato
     * POST /pratos
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome'        => 'required|string|max:255',
            'preco'       => 'required|numeric',
            'calorias'    => 'required|integer',
            'descricao'   => 'nullable|string',
            'alimento_id' => 'required|exists:alimentos,id',
        ]);

        Prato::create($request->all());

        return redirect()->route('pratos.index')->with('success', 'Prato criado com sucesso!');
    }

    /**
     * Mostra prato específico
     * GET /pratos/{id}
     */
    public function show($id)
    {
        $prato = Prato::with('alimento', 'avaliacoes')->findOrFail($id);
        return view('pratos.show', compact('prato'));
    }

    /**
     * Mostra formulário de edição
     * GET /pratos/{id}/edit
     */
    public function edit($id)
    {
        $prato = Prato::findOrFail($id);
        $alimentos = Alimento::all();
        return view('pratos.edit', compact('prato', 'alimentos'));
    }

    /**
     * Atualiza prato
     * PUT/PATCH /pratos/{id}
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nome'        => 'required|string|max:255',
            'preco'       => 'required|numeric',
            'calorias'    => 'required|integer',
            'descricao'   => 'nullable|string',
            'alimento_id' => 'required|exists:alimentos,id',
        ]);

        $prato = Prato::findOrFail($id);
        $prato->update($request->all());

        return redirect()->route('pratos.index')->with('success', 'Prato atualizado com sucesso!');
    }

    /**
     * Mostra menu agrupado por categoria de alimento
     * GET /menu
     */
    public function menu()
    {
        $pratos = Prato::with('alimento')->get();

        $menu = $pratos->groupBy(function ($prato) {
            return $prato->alimento->tipo ?? 'sem categoria';
        });

        return view('pratos.menu', compact('menu'));
    }

    /**
     * Apaga prato
     * DELETE /pratos/{id}
     */
    public function destroy($id)
    {
        $prato = Prato::findOrFail($id);
        $prato->delete();

        return redirect()->route('pratos.index')->with('success', 'Prato apagado com sucesso!');
    }
}
