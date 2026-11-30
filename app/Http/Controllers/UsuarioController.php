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

        $usuarios = $query->latest('id')->get(['id', 'name', 'email', 'created_at']);

        return response()->json($usuarios);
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
