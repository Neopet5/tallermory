@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')

<div class="d-flex align-items-end justify-content-between mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-family:'Syne';font-size:28px;">
            Usuarios
            <span class="ms-2 badge rounded-pill"
                  style="background:#EEF2FD;color:#1B3FA0;">
                {{ $users->total() }}
            </span>
        </h1>
        <p class="text-muted mb-0">Gestión de accesos al sistema</p>
    </div>

    <a href="{{ route('users.create') }}"
       style="background:#ffa304;color:#fff;border-radius:10px;padding:9px 20px;text-decoration:none;">
        <i class="bi bi-plus-lg"></i> Añadir usuario
    </a>
</div>

{{-- 🔎 FILTROS --}}
<form method="GET" class="mb-4"
      style="background:#fff;border:1px solid #E5E3DC;border-radius:12px;padding:16px;">

    <div class="row g-3">

        <div class="col-md-4">
            <label>Buscar</label>
            <input type="text" name="search" class="form-control"
                   placeholder="Nombre, usuario o email"
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <label>Rol</label>
            <select name="role" class="form-select">
                <option value="">Todos</option>
                <option value="administrador" {{ request('role')=='administrador' ? 'selected' : '' }}>Administrador</option>
                <option value="cajero" {{ request('role')=='cajero' ? 'selected' : '' }}>Cajero</option>
                <option value="joyero" {{ request('role')=='joyero' ? 'selected' : '' }}>Joyero</option>
            </select>
        </div>

        <div class="col-md-3 d-flex align-items-end gap-2">
            <button class="btn w-100" style="background:#ffa304;color:#fff;">
                Filtrar
            </button>

            <a href="{{ route('users.index') }}"
               class="btn w-100"
               style="background:#F1EFE8;color:#5F5E5A;">
                Limpiar
            </a>
        </div>

    </div>
</form>

{{-- ALERTAS --}}
@if(session('success'))
<div style="background:#EDFAF4;border:1px solid #5DCAA5;border-radius:10px;padding:12px;margin-bottom:16px;color:#085041;">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="background:#FCEBEB;border:1px solid #F09595;border-radius:10px;padding:12px;margin-bottom:16px;color:#791F1F;">
    {{ session('error') }}
</div>
@endif

{{-- TABLA --}}
<div style="background:#fff;border:1px solid #E5E3DC;border-radius:14px;overflow:hidden;">

    <div class="table-responsive">
        <table class="table mb-0">

            <thead style="background:#F8F7F4;">
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)

                @php
                    $roles = [
                        'administrador' => ['bg'=>'#FCEBEB','color'=>'#A32D2D'],
                        'cajero' => ['bg'=>'#FFF8E6','color'=>'#92620A'],
                        'joyero' => ['bg'=>'#EEF2FD','color'=>'#1B3FA0'],
                    ];
                    $rol = $roles[strtolower($user->role)] ?? ['bg'=>'#F1EFE8','color'=>'#5F5E5A'];
                @endphp

                <tr>

                    <td>{{ $user->id }}</td>

                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:30px;height:30px;border-radius:50%;
                                        background:#EEF2FD;color:#1B3FA0;
                                        display:flex;align-items:center;justify-content:center;">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                            {{ $user->name }}
                        </div>
                    </td>

                    <td>{{ $user->nombre ?? '—' }}</td>

                    <td>{{ $user->email }}</td>

                    <td>
                        <span style="background:{{ $rol['bg'] }};color:{{ $rol['color'] }};
                                     padding:3px 10px;border-radius:20px;font-size:12px;">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    <td>
                        <div class="d-flex gap-2">

                         {{-- VER --}}
                        <a href="{{ route('users.show', $user->id) }}"
                           class="btn btn-sm"
                           style="background:#E8F8F5; color:#1ABC9C;">
                            <i class="bi bi-eye"></i>
                        </a>

                        {{-- EDITAR --}}
                        <a href="{{ route('users.edit', $user->id) }}"
                           class="btn btn-sm"
                           style="background:#EEF2FD; color:#1B3FA0;">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- ELIMINAR --}}
                        <form action="{{ route('users.destroy', $user->id) }}"
                              method="POST"
                              onsubmit="return confirm('¿Eliminar a {{ $user->name }}?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm"
                                    style="background:#FDF0EE; color:#D94F3D;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>

                    </div>
                </td>

            </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center p-5 text-muted">
                        No hay usuarios registrados
                    </td>
                </tr>

                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- PAGINACIÓN --}}
<div class="mt-4">
    {{ $users->links() }}
</div>

@endsection