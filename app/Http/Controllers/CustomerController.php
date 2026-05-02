<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{

    // LISTA
    
    public function index(Request $request)
    {
        $customers = Customer::search($request->search)->paginate(10);



        return view('customers.index', compact('customers'));
    }

    // CREAR
    public function create()
    {
        return view('customers.create');
    }

    // GUARDAR
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20'
        ]);

        Customer::create($request->only('name','phone'));

        return redirect()
            ->route('customers.index')
            ->with('success','Cliente registrado correctamente');
    }

    // SHOW (DETALLE + HISTORIAL)
    public function show(Customer $customer)
    {
        // cargar órdenes con relación a usuario
        $orders = $customer->orders()
                    ->with('user')
                    ->latest()
                    ->get();

        // cálculos
        $totalGastado = $orders->sum('total');
        $totalAnticipo = $orders->sum('advance'); // si tienes campo
        $porEstado = $orders->groupBy('status')->map->count();

        return view('customers.show', compact(
            'customer',
            'orders',
            'totalGastado',
            'totalAnticipo',
            'porEstado'
        ));
    }

    // EDITAR
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    // ACTUALIZAR
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20'
        ]);

        $customer->update($request->only('name','phone'));

        return redirect()
            ->route('customers.index')
            ->with('success','Cliente actualizado correctamente.');
    }

    // ELIMINAR
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success','Cliente eliminado correctamente.');
    }
}