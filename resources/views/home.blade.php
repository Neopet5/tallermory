@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="mb-5">
    <h2 class="fw-bold">Taller Mory</h2>
    <p class="text-muted">
        Administra tu taller de forma inteligente y rápida.
    </p>
</div>

<div class="row g-4 mb-5">

    <div class="col-md-4">
        <a href="{{ route('customers.index') }}" class="text-decoration-none">
            <div class="module-card p-4 h-100">
                <div class="icon bg-primary">
                    <i class="bi bi-people"></i>
                </div>
                <h5 class="mt-3">Clientes</h5>
                <p class="text-muted mb-0">
                    Consulta, edita y administra tus clientes.
                </p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('orders.index') }}" class="text-decoration-none">
            <div class="module-card p-4 h-100">
                <div class="icon bg-warning">
                    <i class="bi bi-journal-text"></i>
                </div>
                <h5 class="mt-3">Notas</h5>
                <p class="text-muted mb-0">
                    Control de pedidos y trabajos.
                </p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        @auth
             @if(strtolower(auth()->user()->role->name ?? auth()->user()->role) === 'administrador')
        <a href="{{ url('/users') }}" class="text-decoration-none">
            <div class="module-card p-4 h-100">
                <div class="icon bg-success">
                    <i class="bi bi-person-badge"></i>
                </div>
                <h5 class="mt-3">Usuarios</h5>
                <p class="text-muted mb-0">
                    Administra tu equipo de trabajo.
                </p>
            </div>
        </a>
        @endif
        @endauth
    </div>

</div>

<div class="highlight-box p-5 mb-5 d-flex align-items-center justify-content-between flex-wrap">

    <div>
        <h4 class="fw-bold mb-2">Trabaja más rápido ⚡</h4>
        <p class="text-muted mb-0">
            Accede a tus funciones principales en segundos.
        </p>
    </div>

    <div class="mt-3 mt-md-0">
        <a href="{{ route('orders.create') }}" class="btn w-100" style="background:#ffa304; color:#fff;">
            <i class="bi bi-plus-lg"></i> Nueva nota
        </a>
    </div>

</div>

{{-- ACTIVIDAD DINÁMICA --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <h6 class="fw-bold mb-3">Últimos movimientos</h6>

        @forelse($movimientos as $mov)
            <div class="d-flex justify-content-between mb-2">
                <span>{{ $mov['texto'] }}</span>
                <small class="text-muted">
                    {{ \Carbon\Carbon::parse($mov['fecha'])->diffForHumans() }}
                </small>
            </div>
        @empty
            <p class="text-muted mb-0">No hay movimientos recientes</p>
        @endforelse

    </div>
</div>

<style>
.module-card {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #eee;
    transition: 0.25s;
    cursor: pointer;
}

.module-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

.icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 20px;
}

.highlight-box {
    background: linear-gradient(135deg, #f8f7f4, #ffffff);
    border-radius: 20px;
    border: 1px solid #eee;
}
</style>

@endsection