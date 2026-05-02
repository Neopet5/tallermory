@extends('layouts.app')

@section('title', 'Notas de trabajo')

@section('content')

@php
$estados = [
    'pendiente'  => ['bg'=>'#FFF8E6','color'=>'#92620A','label'=>'Pendiente',  'icon'=>'bi-clock'],
    'en_proceso' => ['bg'=>'#EEF2FD','color'=>'#1B3FA0','label'=>'En proceso', 'icon'=>'bi-gear'],
    'terminado'  => ['bg'=>'#EDFAF4','color'=>'#1E7A5A','label'=>'Terminado',  'icon'=>'bi-check-circle'],
    'entregado'  => ['bg'=>'#F1EFE8','color'=>'#5F5E5A','label'=>'Entregado',  'icon'=>'bi-box-arrow-right'],
    'cancelado'  => ['bg'=>'#FCEBEB','color'=>'#A32D2D','label'=>'Cancelado',  'icon'=>'bi-x-circle'],
];
@endphp

{{-- Encabezado --}}
<div class="d-flex align-items-end justify-content-between mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-family:'Syne',sans-serif;font-size:28px;letter-spacing:-0.4px;">
            Notas de trabajo
            <span class="ms-2 badge rounded-pill"
                  style="background:#EEF2FD;color:#1B3FA0;font-size:13px;font-weight:600;vertical-align:middle;">
                {{ $orders->total() }}
            </span>
        </h1>
        <p class="text-muted mb-0" style="font-size:13px;">Control de reparaciones y hechuras</p>
    </div>
    <a href="{{ route('orders.create') }}"
       style="background:#ffa304;color:#fff;border-radius:10px;font-size:14px;font-weight:500;
              padding:9px 20px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
        <i class="bi bi-plus-lg"></i> Nueva nota
    </a>
</div>

{{-- Alerta --}}
@if(session('success'))
    <div style="background:#EDFAF4;border:1px solid #5DCAA5;border-radius:10px;padding:12px 16px;
                margin-bottom:16px;display:flex;align-items:center;gap:10px;font-size:13px;color:#085041;">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
@endif

{{-- Filtros --}}
<form method="GET" action="{{ route('orders.index') }}"
      style="background:#fff;border:1px solid #E5E3DC;border-radius:13px;
             padding:16px 20px;margin-bottom:16px;">
    <div class="row g-2 align-items-end">

        <div class="col-md-1">
            <label style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Orden</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="# ID"
                   style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #E5E3DC;font-size:13px;">
        </div>

        <div class="col-md-2">
            <label style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Cliente</label>
            <select name="customer_id"
                    style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #E5E3DC;font-size:13px;color:#1A1916;background:#fff;">
                <option value="">Todos</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ request('customer_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Empleado</label>
            <select name="user_id"
                    style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #E5E3DC;font-size:13px;color:#1A1916;background:#fff;">
                <option value="">Todos</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ request('user_id')==$u->id?'selected':'' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Estado</label>
            <select name="status"
                    style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #E5E3DC;font-size:13px;color:#1A1916;background:#fff;">
                <option value="">Todos</option>
                @foreach($estados as $v => $info)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $info['label'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Pago</label>
            <select name="payment"
                    style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #E5E3DC;font-size:13px;color:#1A1916;background:#fff;">
                <option value="">Todos</option>
                <option value="paid"    {{ request('payment')=='paid'   ?'selected':'' }}>Liquidado</option>
                <option value="pending" {{ request('payment')=='pending' ?'selected':'' }}>Pendiente</option>
            </select>
        </div>

        <div class="col-md-1">
            <label style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Desde</label>
            <input type="date" name="from" value="{{ request('from') }}"
                   style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #E5E3DC;font-size:13px;">
        </div>

        <div class="col-md-1">
            <label style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;letter-spacing:.07em;display:block;margin-bottom:5px;">Hasta</label>
            <input type="date" name="to" value="{{ request('to') }}"
                   style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #E5E3DC;font-size:13px;">
        </div>

        <div class="col-md-1 d-flex gap-2 align-items-end">
            <button type="submit"
                    style="background:#ffa304;color:#fff;border:none;border-radius:8px;font-size:13px;
                           font-weight:500;padding:8px 14px;cursor:pointer;display:inline-flex;align-items:center;gap:5px;white-space:nowrap;">
                <i class="bi bi-funnel"></i> Filtrar
            </button>
        </div>

        @if(request()->hasAny(['search','customer_id','user_id','status','payment','from','to']))
        <div class="col-auto">
            <a href="{{ route('orders.index') }}"
               style="background:#FDF0EE;color:#D94F3D;border-radius:8px;font-size:13px;
                      font-weight:500;padding:8px 14px;text-decoration:none;
                      display:inline-flex;align-items:center;gap:5px;white-space:nowrap;">
                <i class="bi bi-x-lg"></i> Limpiar
            </a>
        </div>
        @endif

    </div>
</form>

{{-- Tabla --}}
<div style="background:#fff;border:1px solid #E5E3DC;border-radius:14px;overflow:hidden;
            box-shadow:0 4px 16px rgba(0,0,0,.06);">
    <div class="table-responsive">
        <table class="table mb-0" style="font-size:13px;min-width:1100px;">
            <thead style="background:#F8F7F4;border-bottom:1px solid #E5E3DC;">
                <tr>
                    @foreach(['#','Cliente','Empleado','Trabajo','Urgente','Total','Fecha de Entrega','Pago','Estado','Acciones'] as $col)
                    <th style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;
                                letter-spacing:.08em;padding:12px 12px;border:none;white-space:nowrap;">
                        {{ $col }}
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                @php
                    $pendiente = $order->total - $order->advance;
                    $liquidado = $order->advance >= $order->total;
                    $entrega   = $order->delivery_date
                        ? \Carbon\Carbon::parse($order->delivery_date)
                        : null;
                    $est = $estados[$order->status] ?? ['bg'=>'#F1EFE8','color'=>'#5F5E5A','label'=>ucfirst($order->status ?? ''),'icon'=>'bi-dash'];
                    $tipos = [
                        'reparacion' => ['bg'=>'#FAECE7','color'=>'#993C1D'],
                        'hechura'    => ['bg'=>'#EEF2FD','color'=>'#1B3FA0'],
                        'venta'      => ['bg'=>'#EDFAF4','color'=>'#1E7A5A'],
                    ];
                    $tipo = $tipos[$order->service_type] ?? ['bg'=>'#F1EFE8','color'=>'#5F5E5A'];
                @endphp
                <tr style="border-bottom:1px solid #E5E3DC;transition:background .12s;
                            {{ $liquidado ? 'background:#F6FEF9;' : '' }}"
                    onmouseover="this.style.background='#F9F8F5'"
                    onmouseout="this.style.background='{{ $liquidado ? '#F6FEF9' : 'transparent' }}'">

                    {{-- ID --}}
                    <td style="padding:11px 12px;border:none;vertical-align:middle;">
                        <div style="display:flex;align-items:center;gap:5px;">
                            <span style="background:#F8F7F4;border:1px solid #E5E3DC;color:#7A7870;
                                         font-size:11px;font-weight:600;padding:2px 7px;border-radius:5px;">
                                {{ $order->id }}
                            </span>
                        </div>
                    </td>

                    {{-- Cliente --}}
                    <td style="padding:11px 12px;border:none;vertical-align:middle;">
                        <div style="display:flex;align-items:center;gap:7px;">
                            <div style="width:28px;height:28px;border-radius:50%;background:#EEF2FD;color:#1B3FA0;
                                        font-size:11px;font-weight:600;flex-shrink:0;
                                        display:flex;align-items:center;justify-content:center;">
                                {{ strtoupper(substr($order->customer->name ?? 'X', 0, 1)) }}
                            </div>
                            <span style="font-weight:500;">{{ $order->customer->name ?? '—' }}</span>
                        </div>
                    </td>

                    {{-- Empleado --}}
                    <td style="padding:11px 12px;border:none;vertical-align:middle;color:#7A7870;font-size:12px;">
                        {{ $order->user->name ?? '—' }}
                    </td>

                    {{-- Tipo --}}
                    <td style="padding:11px 12px;border:none;vertical-align:middle;">
                        <span style="background:{{ $tipo['bg'] }};color:{{ $tipo['color'] }};
                                     font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;">
                            {{ ucfirst($order->service_type) }}
                        </span>
                    </td>

                    {{-- Urgente --}}
                    <td style="padding:11px 12px;border:none;vertical-align:middle;">
                        @if($order->is_urgent)
                            <span style="background:#FCEBEB;color:#A32D2D;font-size:11px;font-weight:600;
                                         padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;">
                                <i class="bi bi-exclamation-triangle"></i> Sí
                            </span>
                        @else
                            <span style="background:#F1EFE8;color:#7A7870;font-size:11px;
                                         padding:3px 9px;border-radius:20px;">No</span>
                        @endif
                    </td>

                    {{-- Total --}}
                    <td style="padding:11px 12px;border:none;vertical-align:middle;font-weight:600;">
                        ${{ number_format($order->total, 2) }}
                    </td>

                    {{-- Entrega --}}
                    <td style="padding:11px 12px;border:none;vertical-align:middle;">
                        @if(!$entrega)
                            <span style="color:#B4B2A9;">—</span>
                        @elseif($entrega->isPast() && !$entrega->isToday())
                            <span style="background:#FCEBEB;color:#A32D2D;font-size:11px;font-weight:600;
                                         padding:3px 9px;border-radius:20px;white-space:nowrap;">
                                <i class="bi bi-calendar-x me-1"></i>{{ $entrega->format('d/m/Y') }}
                            </span>
                        @elseif($entrega->isToday())
                            <span style="background:#FFF8E6;color:#92620A;font-size:11px;font-weight:600;
                                         padding:3px 9px;border-radius:20px;">
                                <i class="bi bi-calendar-check me-1"></i>Hoy
                            </span>
                        @else
                            <span style="background:#F1EFE8;color:#5F5E5A;font-size:11px;
                                         padding:3px 9px;border-radius:20px;white-space:nowrap;">
                                <i class="bi bi-calendar3 me-1"></i>{{ $entrega->format('d/m/Y') }}
                            </span>
                        @endif
                    </td>

                    {{-- Pago --}}
                    <td style="padding:11px 12px;border:none;vertical-align:middle;">
                        @if($liquidado)
                            <span style="background:#EDFAF4;color:#1E7A5A;font-size:11px;font-weight:600;
                                         padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:3px;">
                                <i class="bi bi-check-circle"></i> Liquidado
                            </span>
                        @else
                            <span style="background:#FCEBEB;color:#A32D2D;font-size:11px;font-weight:600;
                                         padding:3px 9px;border-radius:20px;white-space:nowrap;">
                                Resta ${{ number_format($pendiente, 2) }}
                            </span>
                        @endif
                    </td>

                    {{-- Estado --}}
                    <td style="padding:11px 12px;border:none;vertical-align:middle;">
                        <span style="background:{{ $est['bg'] }};color:{{ $est['color'] }};
                                     font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;
                                     white-space:nowrap;display:inline-flex;align-items:center;gap:3px;">
                            <i class="bi {{ $est['icon'] }}"></i> {{ $est['label'] }}
                        </span>
                    </td>

                    {{-- Acciones --}}
                    <td style="padding:11px 12px;border:none;vertical-align:middle;">
                        <div class="d-flex align-items-center gap-1">
                            <a href="{{ route('orders.show', $order) }}"
                               style="background:#EEF2FD;color:#1B3FA0;text-decoration:none;font-size:11px;
                                      font-weight:500;padding:5px 9px;border-radius:7px;
                                      display:inline-flex;align-items:center;gap:3px;">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('orders.edit', $order) }}"
                               style="background:#FFF8E6;color:#92620A;text-decoration:none;font-size:11px;
                                      font-weight:500;padding:5px 9px;border-radius:7px;
                                      display:inline-flex;align-items:center;gap:3px;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="{{ route('orders.print', $order) }}" target="_blank"
                               style="background:#F1EFE8;color:#5F5E5A;text-decoration:none;font-size:11px;
                                      font-weight:500;padding:5px 9px;border-radius:7px;
                                      display:inline-flex;align-items:center;gap:3px;">
                                <i class="bi bi-printer"></i>
                            </a>

                            @if(auth()->user()->role === 'administrador')

                            <form action="{{ route('orders.destroy', $order) }}" method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('¿Eliminar orden #{{ $order->id }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        style="background:#FDF0EE;color:#D94F3D;border:none;cursor:pointer;
                                               font-size:11px;padding:5px 9px;border-radius:7px;
                                               display:inline-flex;align-items:center;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                            @endif

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="11" style="padding:60px 20px;border:none;text-align:center;">
                        <i class="bi bi-journal-x" style="font-size:40px;color:#D3D1C7;display:block;margin-bottom:12px;"></i>
                        <span style="color:#7A7870;font-size:14px;">No hay notas registradas.</span>
                        <br>
                        <a href="{{ route('orders.create') }}"
                           style="display:inline-flex;align-items:center;gap:5px;margin-top:12px;
                                  background:#EEF2FD;color:#1B3FA0;text-decoration:none;
                                  font-size:13px;font-weight:500;padding:7px 16px;border-radius:8px;">
                            <i class="bi bi-plus-lg"></i> Crear la primera
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- PAGINACIÓN --}}
<div class="mt-4">
    {{ $orders->links() }}
</div>

@endsection