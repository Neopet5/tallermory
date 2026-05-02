@extends('layouts.app')

@section('title', 'Usuario: ' . $user->name)

@section('content')

@php
$estados = [
    'pendiente'  => ['bg'=>'#FFF3CD','color'=>'#856404','label'=>'Pendiente',  'icon'=>'bi-hourglass-split'],
    'en_proceso' => ['bg'=>'#D1ECF1','color'=>'#0C5460','label'=>'En proceso', 'icon'=>'bi-gear-fill'],
    'terminado'  => ['bg'=>'#D4EDDA','color'=>'#155724','label'=>'Terminado',  'icon'=>'bi-check-circle-fill'],
    'entregado'  => ['bg'=>'#E2E3E5','color'=>'#383D41','label'=>'Entregado',  'icon'=>'bi-truck'],
    'cancelado'  => ['bg'=>'#F8D7DA','color'=>'#721C24','label'=>'Cancelado',  'icon'=>'bi-x-circle-fill'],
];
@endphp

{{-- HEADER --}}
<div class="d-flex align-items-center gap-3 mb-4">

    <a href="{{ route('users.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i>
    </a>

    <div>
        <h1 class="fw-bold mb-0">{{ $user->name }}</h1>
        <p class="text-muted mb-0">
            {{ ucfirst($user->role) }} · {{ $user->email }}
        </p>
    </div>

</div>

{{-- FILTROS --}}
<form method="GET" class="card p-3 mb-4">
    <div class="row g-3">

        <div class="col-md-3">
            <label>Estado</label>
            <select name="status" class="form-select">
                <option value="">Todos</option>
                @foreach($estados as $key => $info)
                    <option value="{{ $key }}" {{ request('status')==$key ? 'selected' : '' }}>
                        {{ $info['label'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label>Desde</label>
            <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
        </div>

        <div class="col-md-3">
            <label>Hasta</label>
            <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn w-100" style="background:#ffa304; color:#fff;">
                Filtrar
            </button>
        </div>

    </div>
</form>

{{-- RESUMEN --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card p-3">
            <small>Total órdenes</small>
            <h4>{{ $totalOrdenes }}</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <small>En proceso</small>
            <h4 class="text-primary">{{ $porEstado['en_proceso'] ?? 0 }}</h4>
        </div>
    </div>

    {{-- PRÓXIMAS ENTREGAS --}}
    <div class="col-md-6">
        <div class="card p-3">
            <small>Próximas entregas</small>

            @if($proximas->isEmpty())
                <p class="text-muted mb-0">Sin entregas próximas</p>
            @else
                <ul class="mb-0 list-unstyled">
                    @foreach($proximas as $p)

                        @php
                            $est = $estados[$p->status] ?? [
                                'bg'=>'#F1EFE8',
                                'color'=>'#5F5E5A',
                                'label'=>ucfirst(str_replace('_',' ', $p->status)),
                                'icon'=>'bi-dash'
                            ];
                        @endphp

                        <li class="d-flex justify-content-between align-items-center mb-2">

                            <span>
                                #{{ $p->id }} —
                                {{ optional($p->delivery_date)->format('d/m') }}
                                · {{ $p->customer->name ?? '-' }}

                                <span style="background:{{ $est['bg'] }};color:{{ $est['color'] }};
                                             font-size:10px;font-weight:600;padding:2px 7px;border-radius:12px;
                                             margin-left:6px;">
                                    {{ $est['label'] }}
                                </span>
                            </span>

                            <a href="{{ route('orders.show', $p->id) }}" 
                                class="btn btn-sm btn-light"
                                title="Ver orden">
                                <i class="bi bi-eye"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

        </div>
    </div>

</div>

{{-- TABLA --}}
<div class="card">

    <div class="p-3 border-bottom d-flex justify-content-between">
        <strong>Órdenes asignadas</strong>
        <small>{{ $totalOrdenes }} órdenes</small>
    </div>

    @if($orders->isEmpty())

        <div class="p-4 text-center text-muted">
            Sin órdenes
        </div>

    @else

    <div class="table-responsive">
        <table class="table">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Entrega</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $order)

                @php
                    $est = $estados[$order->status] ?? [
                        'bg'=>'#F1EFE8',
                        'color'=>'#5F5E5A',
                        'label'=>ucfirst(str_replace('_',' ', $order->status)),
                        'icon'=>'bi-dash'
                    ];
                @endphp

                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->customer->name ?? '-' }}</td>
                    <td>{{ ucfirst($order->service_type) }}</td>
                    <td>{{ optional($order->delivery_date)->format('d/m/Y') }}</td>
                    <td>${{ number_format($order->total,2) }}</td>

                    <td>
                        <span style="background:{{ $est['bg'] }};color:{{ $est['color'] }};
                                     font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;
                                     display:inline-flex;align-items:center;gap:4px;">
                            <i class="bi {{ $est['icon'] }}"></i>
                            {{ $est['label'] }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('orders.show',$order->id) }}" class="btn btn-sm btn-light">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>

                @endforeach
            </tbody>

        </table>
    </div>

    <div class="p-3">
        {{ $orders->links() }}
    </div>

    @endif

</div>

@endsection