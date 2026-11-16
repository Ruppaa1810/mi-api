<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Resumen para el panel de administración (Notion: RF-PA-002 y RF-PA-005).
     */
    public function index()
    {
        $resumen = [
            'pedidos_pendientes' => Pedido::where('estado', 'Pendiente')->count(),
            'productos_agotados' => Producto::where('stock', 0)->count(),
            // Usuarios que se registraron en los últimos 7 días
            'usuarios_nuevos'    => User::where('created_at', '>=', now()->subWeek())->count(),
            // Alerta de stock bajo: productos con 5 unidades o menos (sin contar los agotados)
            'stock_bajo'         => Producto::where('stock', '>', 0)
                                        ->where('stock', '<=', 5)
                                        ->orderBy('stock')
                                        ->get(['id', 'nombre', 'stock']),
        ];

        return response()->json($resumen);
    }
}
