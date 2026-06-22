<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        $usuario = Usuario::where('login', $request->login)
            ->orWhere('email', $request->login)
            ->first();

        if (!$usuario) {
            return back()->withErrors(['login' => 'Usuario no encontrado.']);
        }

        if (!Hash::check($request->password, $usuario->password_hash)) {
            return back()->withErrors(['login' => 'Contraseña incorrecta.']);
        }

        if (!$usuario->estado) {
            return back()->withErrors(['login' => 'Usuario inactivo. Contacte al administrador.']);
        }

        Auth::loginUsingId($usuario->id_usuario);
        $request->session()->regenerate();

        $roleName = $usuario->rol->nombre_rol;
        
        if ($roleName === 'Administrador') {
            return redirect()->route('dashboard');
        } elseif ($roleName === 'Vendedor') {
            return redirect()->route('ventas.create');
        } elseif ($roleName === 'Encargado Taller') {
            return redirect()->route('inventario.index');
        }

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}