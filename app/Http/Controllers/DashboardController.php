<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Obtener fechas desde el formulario (opcional)
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $joyeroId = $request->input('joyero_id');

        // Query base
        $query = Order::query();

        // Aplicar filtro si existen fechas
        if ($fechaInicio && $fechaFin) {
            $query->whereBetween('delivery_date', [$fechaInicio, $fechaFin]);
        }

        // Aplicar filtro joyero
        if ($joyeroId) {
        $query->where('user_id', $joyeroId);
    }

        return view('dashboard', [

            'totalOrders' => (clone $query)->count(),

            'enProceso' => (clone $query)->where('status', 'en_proceso')->count(),
            'terminadas' => (clone $query)->where('status', 'terminado')->count(),
            'entregadas' => (clone $query)->where('status', 'entregado')->count(),
            'canceladas' => (clone $query)->where('status', 'cancelado')->count(),

            'totalCustomers' => Customer::count(),

            'recentOrders' => (clone $query)->with('customer')
                ->latest()
                ->take(5)
                ->get(),

            'proximasEntregas' => (clone $query)->with('customer')
                ->whereDate('delivery_date', '>=', now())
                ->orderBy('delivery_date')
                ->take(5)
                ->get(),

            'joyeros' => User::where('role', 'Joyero')
                        ->orderBy('name')
                        ->get()

        ]);
    }
}