@extends('layouts.app')

@section('title', 'Editar Orden')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('orders.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left"></i>
    </a>

    <h3 class="fw-bold mb-0" style="font-family:'Syne'">
        Nota #{{ $order->id }}
    </h3>
</div>

<form action="{{ route('orders.update', $order) }}" method="POST">
@csrf
@method('PUT')

{{-- INFO GENERAL --}}
<div class="card shadow-sm mb-4">
<div class="card-body">

<div class="row g-3">

<div class="col-md-3">
<label>Cliente</label>
<select name="customer_id" class="form-select">
@foreach($customers as $c)
<option value="{{ $c->id }}" {{ $order->customer_id == $c->id ? 'selected' : '' }}>
{{ $c->name }}
</option>
@endforeach
</select>
</div>

<div class="col-md-3">
<label>Empleado</label>
<select name="user_id" class="form-select">
<option value="">Sin asignar</option>
@foreach($users as $u)
<option value="{{ $u->id }}" {{ $order->user_id == $u->id ? 'selected' : '' }}>
{{ $u->name }}
</option>
@endforeach
</select>
</div>

<div class="col-md-3">
<label>Servicio</label>
<select name="service_type" class="form-select">
<option value="reparacion" {{ $order->service_type == 'reparacion' ? 'selected' : '' }}>Reparación</option>
<option value="hechura" {{ $order->service_type == 'hechura' ? 'selected' : '' }}>Hechura</option>
</select>
</div>

<div class="col-md-2">
<label>Entrega</label>
<input type="date"
name="delivery_date"
value="{{ \Carbon\Carbon::parse($order->delivery_date)->format('Y-m-d') }}"
class="form-control">
</div>

<div class="col-md-1 d-flex align-items-end">
<div class="form-check">



<input type="checkbox"
class="form-check-input"
name="is_urgent"
value="1"
{{ $order->is_urgent ? 'checked' : '' }}>
<label class="form-check-label text-danger fw-bold">Urgente</label>
</div>
</div>

</div>
</div>
</div>

{{-- ITEMS --}}
<div class="card shadow-sm mb-4">
<div class="card-body">

<div id="items-container">

@forelse($order->items ?? [] as $item)
<div class="d-flex gap-2 mb-2 item-row">

<input type="text"
name="items[]"
class="form-control"
value="{{ $item['description'] ?? '' }}">

<div style="max-width:120px;">
<div class="input-group input-group-sm">
<span class="input-group-text">$</span>
<input type="number"
name="prices[]"
class="form-control price"
value="{{ $item['price'] ?? 0 }}"
step="0.01"
oninput="calcularTotal()">
</div>
</div>

<button type="button" class="btn btn-danger" onclick="removeItem(this)">
<i class="bi bi-trash"></i>
</button>

</div>
@empty
<p class="text-muted">Sin items</p>
@endforelse

</div>

<button type="button" onclick="addItem()" class="btn btn-outline-primary btn-sm">
<i class="bi bi-plus"></i> Agregar
</button>

<hr>

<h4 class="text-primary">
$<span id="total">{{ number_format($order->total, 2) }}</span>
</h4>

<input type="hidden" name="total" id="total_input" value="{{ $order->total }}">

</div>
</div>

{{-- PAGO --}}
<div class="card shadow-sm mb-4">
<div class="card-body">

<div class="row g-3">

<div class="col-md-4">
<label>Anticipo</label>
<input type="number"
name="advance"
id="advance"
value="{{ $order->advance }}"
class="form-control"
step="0.01"
oninput="calcularPendiente()">
</div>

<div class="col-md-4">
<label>Total</label>
<input type="text"
id="total_display"
class="form-control"
value="{{ number_format($order->total, 2) }}"
readonly>
</div>

<div class="col-md-4">
<label>Pendiente</label>
<input type="text"
id="pending"
class="form-control fw-bold"
readonly>
</div>

</div>

<div class="mt-3 d-flex gap-2">
<button type="button" class="btn btn-success" onclick="liquidar()">
<i class="bi bi-cash"></i> Liquidar
</button>
</div>

<hr>

<div class="row">
<div class="col-md-4">
<label>Status</label>
<select name="status" class="form-select">
<option value="en_proceso" {{ $order->status == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
<option value="terminado" {{ $order->status == 'terminado' ? 'selected' : '' }}>Terminado</option>
<option value="entregado" {{ $order->status == 'entregado' ? 'selected' : '' }}>Entregado</option>
<option value="cancelado" {{ $order->status == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
</select>
</div>
</div>

</div>
</div>

<button class="btn btn-primary">
<i class="bi bi-check-lg"></i> Actualizar
</button>

</form>

{{-- JS --}}
<script>

function addItem(){
let div = document.createElement('div');
div.classList.add('d-flex','gap-2','mb-2','item-row');

div.innerHTML = `
<input type="text" name="items[]" class="form-control">

<div style="max-width:120px;">
<div class="input-group input-group-sm">
<span class="input-group-text">$</span>
<input type="number" name="prices[]" class="form-control price"
step="0.01" oninput="calcularTotal()">
</div>
</div>

<button type="button" class="btn btn-danger" onclick="removeItem(this)">
<i class="bi bi-trash"></i>
</button>
`;

document.getElementById('items-container').appendChild(div);
}

function removeItem(btn){
btn.closest('.item-row').remove();
calcularTotal();
}

function calcularTotal(){
let total = 0;

document.querySelectorAll('.price').forEach(e=>{
let v = parseFloat(e.value);
if(!isNaN(v)) total += v;
});

document.getElementById('total').innerText = total.toFixed(2);
document.getElementById('total_input').value = total.toFixed(2);
document.getElementById('total_display').value = total.toFixed(2);

calcularPendiente();
}

function calcularPendiente(){
let total = parseFloat(document.getElementById('total_input').value) || 0;
let advance = parseFloat(document.getElementById('advance').value) || 0;

let pendiente = total - advance;

let pendingInput = document.getElementById('pending');
pendingInput.value = pendiente.toFixed(2);

if(pendiente <= 0){
pendingInput.classList.remove('text-danger');
pendingInput.classList.add('text-success');
}else{
pendingInput.classList.remove('text-success');
pendingInput.classList.add('text-danger');
}
}

function liquidar(){
let total = parseFloat(document.getElementById('total_input').value) || 0;

document.getElementById('advance').value = total.toFixed(2);

calcularPendiente();
}

// 🔥 Inicializar al cargar
document.addEventListener('DOMContentLoaded', function(){
calcularPendiente();
});

</script>

@endsection