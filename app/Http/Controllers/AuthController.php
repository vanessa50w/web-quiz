<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; // <--- Confira se tem essa linha
use App\Models\User;                 // <--- E essa
use Illuminate\Http\Request;         // <--- E essa
use Illuminate\Support\Facades\Hash; // <--- E essa
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. REGISTRAR NOVO USUÁRIO
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // <--- MUDOU AQUI: Sem Hash::make()
        ]);

        Auth::login($user);

        return response()->json([
            'message' => 'Usuário cadastrado com sucesso!',
            'user' => $user
        ], 201);
    }

    // 2. FAZER LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return response()->json([
                'message' => 'Login realizado!',
                'user' => Auth::user()
            ]);
        }

        // Se falhar
        return response()->json([
            'message' => 'As credenciais estão incorretas.',
        ], 401);
    }

    // 3. SAIR (LOGOUT)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Saiu com sucesso']);
    }
}