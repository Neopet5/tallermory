<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // LISTADO DE USUARIOS (CON FILTROS)
    public function index(Request $request)
    {
        $query = User::query();

        //  BUSCADOR
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('nombre', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // FILTRO POR ROL
        if ($request->role) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('id', 'desc')
                       ->paginate(10)
                       ->withQueryString();

        return view('users.index', compact('users'));
    }

    // CREAR
    public function create()
    {
        return view('users.create');
    }

    // GUARDAR
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'nombre' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'nullable'
        ]);

        User::create([
            'name' => $request->name,
            'nombre' => $request->nombre,
            'email' => $request->email,
            'role' => $request->role ?? 'user',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Usuario creado');
    }

    // 👁 DETALLE USUARIO + ÓRDENES
    public function show(Request $request, User $user)
    {
        $query = $user->orders()->with('customer');

        // FILTROS
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->fecha_inicio) {
            $query->whereDate('delivery_date', '>=', $request->fecha_inicio);
        }

        if ($request->fecha_fin) {
            $query->whereDate('delivery_date', '<=', $request->fecha_fin);
        }

        // ÓRDENES
        $orders = $query->latest()
                        ->paginate(10)
                        ->withQueryString();

        // MÉTRICAS
        $totalOrdenes = $orders->total();

        $porEstado = $orders->getCollection()
            ->groupBy('status')
            ->map->count();

        // PRÓXIMAS ENTREGAS
        $proximas = $user->orders()
            ->with('customer')
            ->whereNotNull('delivery_date')
            ->whereDate('delivery_date', '>=', now())
            ->orderBy('delivery_date')
            ->take(5)
            ->get();

        return view('users.show', compact(
            'user',
            'orders',
            'totalOrdenes',
            'porEstado',
            'proximas'
        ));
    }

    // EDITAR
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

   public function update(Request $request, User $user)
{
    // VALIDACIÓN
    $request->validate([
        'name' => 'required|string|max:255',
        'nombre' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role' => 'required|in:administrador,joyero,cajero',
        'password' => 'nullable|min:6',
    ]);

    // DATOS
    $data = [
        'name' => $request->name,
        'nombre' => $request->nombre,
        'email' => $request->email,
        'role' => $request->role,
    ];

    // PASSWORD (solo si se escribe)
    if ($request->filled('password')) {
        $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
    }

    // ACTUALIZAR
    $user->update($data);

    return redirect()->route('users.index')
        ->with('success', 'Usuario actualizado correctamente');
}

    // ELIMINAR
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Usuario eliminado');
    }
}