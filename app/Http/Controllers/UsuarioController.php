<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // Listado de usuarios para el panel, con su rol y búsqueda por nombre o email
    public function index(Request $request)
    {
        $query = User::with('roles:id,name');

        if ($request->has('q') && $request->q !== '') {
            $busqueda = '%' . mb_strtolower($request->q) . '%';
            $query->where(function ($q) use ($busqueda) {
                $q->whereRaw('LOWER(name) LIKE ?', [$busqueda])
                  ->orWhereRaw('LOWER(email) LIKE ?', [$busqueda]);
            });
        }

        $usuarios = $query->latest('id')->get(['id', 'name', 'email', 'direccion', 'created_at']);

        return response()->json($usuarios);
    }

    // El administrador modifica los datos básicos de un cliente (no la contraseña ni el rol)
    public function update(Request $request, $id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        // Los datos de los administradores no se tocan desde el panel
        if ($usuario->hasRole('Administrador')) {
            return response()->json(['message' => 'No se pueden modificar los datos de un administrador.'], 422);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'direccion' => 'nullable|string|min:5|max:255',
        ]);

        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->direccion = $request->direccion;
        $usuario->save();

        return response()->json([
            'message' => 'Usuario modificado correctamente',
            'data' => $usuario
        ], 200);
    }

    // El usuario logueado guarda su dirección de envío predeterminada
    public function actualizarPerfil(Request $request)
    {
        $request->validate([
            'direccion' => 'nullable|string|min:5|max:255',
        ]);

        $usuario = $request->user();
        $usuario->direccion = $request->direccion;
        $usuario->save();

        return response()->json([
            'message' => 'Perfil actualizado correctamente',
            'data' => $usuario
        ], 200);
    }
}
