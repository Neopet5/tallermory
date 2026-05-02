<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer','user']);

        if ($request->search) {
            $query->where('id', $request->search);
        }

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->payment == 'paid') {
            $query->whereColumn('advance', '>=', 'total');
        }

        if ($request->payment == 'pending') {
            $query->whereColumn('advance', '<', 'total');
        }

        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();
        $customers = Customer::all();
        $users = User::all();

        return view('orders.index', compact('orders','customers','users'));
    }

    public function create()
    {
        return view('orders.create', [
            'customers' => Customer::all(),
            'users' => User::all()
        ]);
    }

    public function store(Request $request)
    {
        $items = [];

        foreach ($request->items ?? [] as $i => $desc) {
            if ($desc) {
                $items[] = [
                    'description' => $desc,
                    'price' => $request->prices[$i] ?? 0
                ];
            }
        }

        Order::create([
            'customer_id' => $request->customer_id,
            'user_id' => $request->user_id,
            'service_type' => $request->service_type,
            'delivery_date' => $request->delivery_date,
            'is_urgent' => $request->has('is_urgent') ? 1 : 0, // 🔥 FIX
            'items' => $items,
            'total' => $request->total,
            'advance' => $request->advance ?? 0,
            'status' => 'en_proceso',
        ]);

        return redirect()->route('orders.index')
            ->with('success','Orden creada');
    }

    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('orders.edit', [
            'order' => $order,
            'customers' => Customer::all(),
            'users' => User::all()
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $items = [];

        foreach ($request->items ?? [] as $i => $desc) {
            if ($desc) {
                $items[] = [
                    'description' => $desc,
                    'price' => $request->prices[$i] ?? 0
                ];
            }
        }

        $order->update([
            'customer_id' => $request->customer_id,
            'user_id' => $request->user_id,
            'service_type' => $request->service_type,
            'delivery_date' => $request->delivery_date,
            'is_urgent' => $request->has('is_urgent'),
            'items' => $items,
            'total' => $request->total,
            'advance' => $request->advance ?? 0,
            'status' => $request->status,
        ]);

        return redirect()->route('orders.index')
            ->with('success','Orden actualizada');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success','Orden eliminada');
    }

    public function print(Order $order)
    {
        return view('orders.print', compact('order'));
    }
}