<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $movimientos = collect();

        $cliente = Customer::latest()->first();
        if ($cliente) {
            $movimientos->push([
                'texto' => 'Cliente agregado',
                'fecha' => $cliente->created_at
            ]);
        }

        $nota = Order::latest()->first();
        if ($nota) {
            $movimientos->push([
                'texto' => 'Nota creada',
                'fecha' => $nota->created_at
            ]);
        }

        $usuario = User::latest()->first();
        if ($usuario) {
            $movimientos->push([
                'texto' => 'Nuevo empleado',
                'fecha' => $usuario->updated_at
            ]);
        }

        $movimientos = $movimientos->sortByDesc('fecha');

        return view('home', compact('movimientos'));
    }
}