<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index() { 
    // Buscar todos os clientes 
    $clientes = Cliente::all(); 
    // // Enviar para a view
     return view('cliente.clientes', compact('clientes'));

      }
    public function store(Request $request)
    {
        // Validação simples
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes,email',
            'password' => 'required|min:6',
            'morada' => 'nullable|string|max:255',
            'nif' => 'nullable|string|max:9',
        ]);

        // Criar cliente
        Cliente::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'password' => bcrypt($request->password), // encripta a password
            'morada' => $request->morada,
            'nif' => $request->nif,
        ]);

        // Redirecionar com mensagem
     return redirect('/')->with('success', 'Cliente registado com sucesso! Faça login para continuar.');
    }
}
