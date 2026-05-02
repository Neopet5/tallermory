@extends('layouts.app')

@section('title', 'Cliente: ' . $customer->name)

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
    <a href="{{ route('customers.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i>
    </a>

    <div>
        <h1 class="fw-bold mb-0">{{ $customer->name }}</h1>
        <p class="text-muted mb-0">
            {{ $customer->phone }} · ID {{ $customer->id }}
        </p>
    </div>

    <a href="{{ route('customers.edit', $customer->id) }}" class="ms-auto btn btn-light">
        <i class="bi bi-pencil"></i>
    </a>
</div>

{{-- TARJETAS --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card p-3">
            <small>Notas</small>
            <h3>{{ $orders->count() }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <small>Total facturado</small>
            <h3 class="text-primary">${{ number_format($totalGastado,2) }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <small>Total pagado</small>
            <h3 class="text-success">${{ number_format($totalAnticipo,2) }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <small>Saldo pendiente</small>
            <h3 class="text-warning">${{ number_format($totalGastado - $totalAnticipo,2) }}</h3>
        </div>
    </div>

</div>

{{-- FILTROS --}}
<form method="GET" class="card p-3 mb-4">
    <div class="row g-3">

        <div class="col-md-3">
            <label>Desde</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>

        <div class="col-md-3">
            <label>Hasta</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>

        <div class="col-md-3">
            <label>Pago</label>
            <select name="payment" class="form-select">
                <option value="">Todos</option>
                <option value="paid" {{ request('payment')=='paid'?'selected':'' }}>Liquidado</option>
                <option value="pending" {{ request('payment')=='pending'?'selected':'' }}>Pendiente</option>
            </select>
        </div>

        <div class="col-md-3 d-flex align-items-end gap-2">
            <button class="btn w-100" style="background:#ffa304;color:#fff;">
                Filtrar
            </button>

            <a href="{{ route('customers.show',$customer->id) }}" class="btn btn-light w-100">
                Limpiar
            </a>
        </div>

    </div>
</form>

{{-- TABLA --}}
<div class="card">

    <div class="p-3 border-bottom">
        <strong>Historial de notas</strong>
    </div>

    @if($orders->isEmpty())

        <div class="p-4 text-center text-muted">
            Sin notas
        </div>

    @else

    <div class="table-responsive">
        <table class="table">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Trabajo</th>
                    <th>Entrega</th>
                    <th>Total</th>
                    <th>Pago</th>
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

                    $pendiente = $order->total - $order->advance;
                @endphp

                <tr>
                    <td>#{{ $order->id }}</td>

                    <td>{{ ucfirst($order->service_type) }}</td>

                    <td>{{ optional($order->delivery_date)->format('d/m/Y') }}</td>

                    <td>${{ number_format($order->total,2) }}</td>

                    <td>
                        @if($order->advance >= $order->total)
                            <span class="badge bg-success">Liquidado</span>
                        @else
                            <span class="badge bg-danger">Resta
                                ${{ number_format($pendiente,2) }}
                            </span>
                        @endif
                    </td>

                    <td>
                        <span style="background:{{ $est['bg'] }};color:{{ $est['color'] }};
                                     padding:4px 10px;border-radius:20px;font-size:12px;
                                     display:inline-flex;align-items:center;gap:5px;">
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

    @endif

</div>

@endsection