<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ticket Orden #{{ $order->id }}</title>

<style>
body{
    font-family: monospace;
    width: 300px;
    margin: auto;
    color: #000;
}

.ticket{
    padding: 10px;
}

.center{
    text-align: center;
}

hr{
    border: none;
    border-top: 1px dashed #000;
    margin: 10px 0;
}

.item{
    display: flex;
    justify-content: space-between;
    font-size: 14px;
}

.total{
    font-size: 16px;
    font-weight: bold;
}

.small{
    font-size: 12px;
}

.logo{
    width: 80px;
    margin: auto;
    display: block;
}

.status-paid{
    color: green;
    font-weight: bold;
}

.status-pending{
    color: red;
    font-weight: bold;
}

.print-btn{
    width: 100%;
    margin-bottom: 10px;
}

@media print{
    .print-btn{
        display: none;
    }
}
</style>
</head>

<body>

<button onclick="window.print()" class="print-btn">🖨 Imprimir</button>

<div class="ticket">

    {{-- LOGO --}}
    <div class="center">
        <img src="{{ asset('images/logo.png') }}" class="logo">
        <h3>Taller de Joyería Mory</h3>
        <div class="small">Centro Joyero Toluca Local 142,148 y 150</div>
        <div class="small">Av. Benito Juárez Garcia Sur 105, 5 de Mayo, 50090 Toluca de Lerdo, Méx.</div>
    </div>

    <hr>

    {{-- DATOS --}}
    <div class="small">
        <strong>Orden:</strong> #{{ $order->id }} <br>
        <strong>Fecha:</strong> {{ now()->format('d/m/Y H:i') }} <br>

        <strong>Cliente:</strong> {{ $order->customer->name ?? '' }} <br>
        <strong>Tel:</strong> {{ $order->customer->phone ?? '—' }} <br>

        <strong>Empleado:</strong> {{ $order->user->name ?? '—' }} <br>
        <strong>Entrega:</strong> {{ $order->delivery_date }} <br>

        @if($order->is_urgent)
            <div style="color:red;">🚨 URGENTE</div>
        @endif
    </div>

    <hr>

    {{-- ITEMS --}}
    @foreach($order->items ?? [] as $item)
    <div class="item">
        <span>{{ $item['description'] }}</span>
        <span>${{ number_format($item['price'],2) }}</span>
    </div>
    @endforeach

    <hr>

    {{-- TOTALES --}}
    <div class="item total">
        <span>Total</span>
        <span>${{ number_format($order->total,2) }}</span>
    </div>

    <div class="item">
        <span>Anticipo</span>
        <span>${{ number_format($order->advance,2) }}</span>
    </div>
    
    <hr>

    {{-- STATUS --}}
    <div class="center">
        @if($order->advance >= $order->total)
            <div class="status-paid">✔ PAGADO</div>
        @else
            <div class="status-pending">❌ PENDIENTE</div>
        @endif
    </div>

    <hr>

    <div class="center small">
        Gracias por su preferencia 🙌
    </div>

</div>

<script>
// imprimir automático
window.onload = function(){
    window.print();
}

// cerrar después de imprimir (opcional)
window.onafterprint = function(){
    window.close();
}
</script>

</body>
</html>