<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // validação simples
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // procurar cliente pelo email
        $cliente = Cliente::where('email', $request->email)->first();

        if ($cliente && Hash::check($request->password, $cliente->password)) {
            // login bem-sucedido → vai para dashboard
            return redirect('/dashboard')->with('success', 'Login efetuado com sucesso!');
        }

        // login falhou
        return back()->withErrors(['email' => 'Credenciais inválidas']);
    }
}
