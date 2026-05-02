@extends('layouts.app')

@section('title', 'Clientes')

@section('content')

<div class="d-flex align-items-end justify-content-between mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-family:'Syne',sans-serif; font-size:28px;">
            Clientes
            <span class="ms-2 badge rounded-pill"
                style="background:#EEF2FD; color:#1B3FA0; font-size:13px;">
                {{ $customers->total() }}
            </span>
        </h1>
        <p class="text-muted mb-0" style="font-size:13px;">
            Clientes Registrados del Taller
        </p>
    </div>

    <a href="{{ route('customers.create') }}"
       class="btn d-flex align-items-center gap-2"
       style="background:#ffa304; color:#fff; border-radius:10px;">
        <i class="bi bi-plus-lg"></i> Nuevo cliente
    </a>

</div>

{{-- Alerta --}}
    @if(session('success'))
    <div style="background:#EDFAF4;border:1px solid #5DCAA5;border-radius:10px;padding:12px 16px;
                margin-bottom:16px;display:flex;align-items:center;gap:10px;font-size:13px;color:#085041;">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
    @endif

{{-- BUSCADOR --}}
<form method="GET" action="{{ route('customers.index') }}" class="mb-3">
    <div class="d-flex gap-2">

        <div style="position:relative; flex:1;">
            <i class="bi bi-search"
               style="position:absolute; top:50%; left:10px; transform:translateY(-50%);
                      color:#A8A6A0;"></i>

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Buscar por nombre o teléfono..."
                   class="form-control"
                   style="padding-left:30px; border-radius:10px;">
        </div>

        <button type="submit"
                class="btn"
                style="background:#ffa304; color:white; border-radius:10px;">
            Buscar
        </button>

        <a href="{{ route('customers.index') }}"
           class="btn"
           style="background:#F1F0EC; border-radius:10px;">
            Limpiar
        </a>

    </div>
</form>

@if($customers->isEmpty())

<div class="text-center py-5"
     style="background:#fff; border:1px solid #E5E3DC; border-radius:14px;">
    <i class="bi bi-people" style="font-size:48px; color:#D3D1C7;"></i>
    <p class="mt-3 text-muted">No hay clientes registrados.</p>
</div>

@else

<div style="background:#fff; border:1px solid #E5E3DC; border-radius:14px;
            overflow:hidden; box-shadow:0 4px 16px rgba(0,0,0,0.06);">

    <table class="table mb-0">
        <thead style="background:#F8F7F4;">
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($customers as $customer)
            <tr onmouseover="this.style.background='#F9F8F5'"
                onmouseout="this.style.background='transparent'">

                <td>
                    <span style="background:#F8F7F4; padding:3px 8px; border-radius:6px;">
                        {{ $customer->id }}
                    </span>
                </td>

                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:34px; height:34px; border-radius:50%;
                                    background:#EEF2FD; color:#1B3FA0;
                                    display:flex; align-items:center; justify-content:center;">
                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                        </div>
                        {{ $customer->name }}
                    </div>
                </td>

                <td>
                    <i class="bi bi-telephone"></i>
                    {{ $customer->phone }}
                </td>

                <td>
                    <div class="d-flex gap-2">

                        {{-- VER --}}
                        <a href="{{ route('customers.show', $customer->id) }}"
                           class="btn btn-sm"
                           style="background:#E8F8F5; color:#1ABC9C;">
                            <i class="bi bi-eye"></i>
                        </a>

                        {{-- EDITAR --}}
                        <a href="{{ route('customers.edit', $customer->id) }}"
                           class="btn btn-sm"
                           style="background:#EEF2FD; color:#1B3FA0;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        
                        @if(auth()->user()->role === 'administrador')

                        <form action="{{ route('customers.destroy', $customer->id) }}"
                              method="POST"
                              onsubmit="return confirm('¿Eliminar a {{ $customer->name }}?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm"
                                    style="background:#FDF0EE; color:#D94F3D;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>

                        @endif

                    </div>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- PAGINACIÓN --}}
<div class="mt-4">
    {{ $customers->appends(request()->query())->links() }}
</div>

@endif

@endsection