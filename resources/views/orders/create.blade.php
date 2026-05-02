@extends('layouts.app')

@section('title', 'Nueva Orden')

@section('content')

<style>
.urgent-active {
    color: #dc2626;
    font-weight: bold;
}
</style>

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('orders.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left"></i>
    </a>

    <div>
        <h3 class="fw-bold mb-0" style="font-family:'Syne'">Nueva orden</h3>
        <small class="text-muted">Registro de servicio</small>
    </div>
</div>

<form action="{{ route('orders.store') }}" method="POST">
@csrf

<div class="card shadow-sm mb-4">
<div class="card-body">

<div class="row g-3">

<div class="col-md-3">
<label>Cliente</label>
<select name="customer_id" class="form-select" required>
<option value="">Seleccionar</option>
@foreach($customers as $c)
<option value="{{ $c->id }}">{{ $c->name }}</option>
@endforeach
</select>
</div>

<div class="col-md-3">
<label>Empleado</label>
<select name="user_id" class="form-select">
<option value="">Sin asignar</option>
@foreach($users as $u)
<option value="{{ $u->id }}">{{ $u->name }}</option>
@endforeach
</select>
</div>

<div class="col-md-3">
<label>Servicio</label>
<select name="service_type" class="form-select">
<option value="reparacion">Reparación</option>
<option value="hechura">Hechura</option>
</select>
</div>

<div class="col-md-2">
<label>Entrega</label>
<input type="date" name="delivery_date" class="form-control" required>
</div>

{{-- URGENTE --}}
<div class="col-md-1 d-flex flex-column justify-content-end">

    <div class="form-check">
        <input type="hidden" name="is_urgent" value="0">

        <input type="checkbox"
               name="is_urgent"
               value="1"
               id="urgentCheck"
               class="form-check-input"
               onchange="toggleUrgente()">

        <label id="urgentLabel" class="form-check-label fw-bold">
            Urgente
        </label>
    </div>

</div>

</div>
</div>
</div>

{{-- ITEMS --}}
<div class="card shadow-sm mb-4">
<div class="card-body">

<h6 class="text-muted mb-3">Detalle</h6>

<div id="items-container">

<div class="d-flex gap-2 mb-2 item-row">
<input type="text" name="items[]" class="form-control" placeholder="Descripción">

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
</div>

</div>

<button type="button" onclick="addItem()" class="btn btn-outline-primary btn-sm">
<i class="bi bi-plus"></i> Agregar
</button>

<hr>

<div class="d-flex justify-content-end">
<h4 class="fw-bold text-primary">$<span id="total">0.00</span></h4>
</div>

<input type="hidden" name="total" id="total_input" value="0">

</div>
</div>

{{-- PAGOS --}}
<div class="card shadow-sm mb-4">
<div class="card-body">

<label>Anticipo</label>
<input type="number"
       name="advance"
       id="advance"
       class="form-control"
       step="0.01"
       value="0"
       oninput="verificarLiquidacion()">

</div>
</div>

<button class="btn btn-primary">
<i class="bi bi-check-lg"></i> Guardar
</button>

</form>

<script>

function addItem(){
let div = document.createElement('div');
div.classList.add('d-flex','gap-2','mb-2','item-row');

div.innerHTML = `
<input type="text" name="items[]" class="form-control">

<div style="max-width:120px;">
<div class="input-group input-group-sm">
<span class="input-group-text">$</span>
<input type="number" name="prices[]" class="form-control price" step="0.01" oninput="calcularTotal()">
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

verificarLiquidacion();
}

function verificarLiquidacion(){
let total = parseFloat(document.getElementById('total_input').value) || 0;
let advance = parseFloat(document.getElementById('advance').value) || 0;

if(advance > total && total > 0){
    document.getElementById('advance').value = total.toFixed(2);
}
}

function toggleUrgente(){
let check = document.getElementById('urgentCheck');
let label = document.getElementById('urgentLabel');

if(check.checked){
    label.classList.add('urgent-active');
    label.innerText = '🚨 URGENTE';
} else {
    label.classList.remove('urgent-active');
    label.innerText = 'Urgente';
}
}

</script>

@endsection