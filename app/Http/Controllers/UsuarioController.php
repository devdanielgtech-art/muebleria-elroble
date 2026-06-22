<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::with('rol')->orderBy('nombre_completo')->paginate(15);
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Rol::where('estado', 1)->get();
        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:150',
            'email' => 'required|email|max:100|unique:usuarios',
            'login' => 'required|string|max:50|unique:usuarios',
            'password' => 'required|string|min:6',
            'telefono' => 'nullable|string|max:20',
            'id_rol' => 'required|exists:roles,id_rol',
        ]);

        Usuario::create([
            'nombre_completo' => $request->nombre_completo,
            'email' => $request->email,
            'login' => $request->login,
            'password_hash' => Hash::make($request->password),
            'telefono' => $request->telefono,
            'id_rol' => $request->id_rol,
            'estado' => 1,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente.');
    }

    public function edit($id)
    {
        $usuario = Usuario::findOrFail($id);
        $roles = Rol::where('estado', 1)->get();
        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'nombre_completo' => 'required|string|max:150',
            'email' => 'required|email|max:100|unique:usuarios,email,' . $id . ',id_usuario',
            'login' => 'required|string|max:50|unique:usuarios,login,' . $id . ',id_usuario',
            'telefono' => 'nullable|string|max:20',
            'id_rol' => 'required|exists:roles,id_rol',
        ]);

        $data = $request->except(['password']);
        
        if ($request->filled('password')) {
            $data['password_hash'] = Hash::make($request->password);
        }

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        
        // Alternar estado (si está activo lo desactiva, si está inactivo lo activa)
        $usuario->estado = !$usuario->estado;
        $usuario->save();

        $mensaje = $usuario->estado ? 'Usuario activado exitosamente.' : 'Usuario desactivado exitosamente.';
        return redirect()->route('usuarios.index')->with('success', $mensaje);
    }
}