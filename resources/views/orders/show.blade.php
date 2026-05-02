@extends('layouts.app')

@section('title', 'Detalle de Orden')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('users.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h3 class="fw-bold mb-0" style="font-family:'Syne'">
            Nota #{{ $order->id }}
        </h3>
        <small class="text-muted">Detalle del servicio</small>
    </div>
</div>

<div class="card border-0 shadow-sm">
<div class="card-body">



{{-- HEADER --}}
<div class="d-flex justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-1">{{ $order->customer->name }}</h5>
        <small class="text-muted">
            Atendido por: {{ $order->user->name ?? 'N/A' }}
        </small>
    </div>

    <div class="text-end">
        <span class="badge bg-primary">{{ $order->service_type }}</span>
        <br>
        <small class="text-muted">
            Entrega: {{ $order->delivery_date }}
        </small>
    </div>
</div>

<hr>

{{-- ITEMS --}}
<h6 class="text-muted mb-3">Detalle</h6>

<table class="table table-sm">
    <thead>
        <tr>
            <th>Descripción</th>
            <th class="text-end">Precio</th>
        </tr>
    </thead>

    <tbody>
        @foreach($order->items as $item)
        <tr>
            <td>{{ $item['description'] }}</td>
            <td class="text-end">${{ number_format($item['price'],2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>

{{-- TOTALES --}}
<div class="d-flex justify-content-end">
    <div style="min-width:250px">

        <div class="d-flex justify-content-between">
            <span class="text-muted">Total:</span>
            <strong>${{ number_format($order->total,2) }}</strong>
        </div>

        <div class="d-flex justify-content-between">
            <span class="text-muted">Anticipo:</span>
            <strong>${{ number_format($order->advance,2) }}</strong>
        </div>

        <div class="d-flex justify-content-between mt-2 border-top pt-2">
            <span class="fw-bold">Restante:</span>
            <span class="fw-bold text-danger">
                ${{ number_format($order->total - $order->advance,2) }}
            </span>
        </div>

    </div>
</div>

<hr>

{{-- FOOTER --}}
<div class="d-flex justify-content-between align-items-center">
    <span class="badge bg-secondary text-uppercase">
        {{ $order->status }}
    </span>

    @if($order->is_urgent)
        <span class="badge bg-danger">
            Urgente
        </span>
    @endif
</div>

</div>
</div>

@endsection