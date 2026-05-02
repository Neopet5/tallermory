@extends('layouts.app')

@section('title', 'Dashboard')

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

{{-- Bienvenida --}}
<div class="mb-4">
    <h1 class="fw-bold mb-1" style="font-family:'Syne',sans-serif;font-size:28px;letter-spacing:-0.4px;">
        Bienvenido, {{ auth()->user()->name ?? '' }}
    </h1>
    <p class="text-muted mb-0" style="font-size:13px;">
        <i class="bi bi-calendar3 me-1"></i>
        {{ \Carbon\Carbon::now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
    </p>
</div>

{{-- Filtro por fecha --}}
<form method="GET" action="{{ route('dashboard') }}"
      style="background:#fff;border:1px solid #E5E3DC;border-radius:13px;
             padding:16px 20px;margin-bottom:20px;">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;
                           letter-spacing:.07em;display:block;margin-bottom:5px;">Fecha inicio</label>
            <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}"
                   style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #E5E3DC;font-size:13px;">
        </div>
        <div class="col-md-3">
            <label style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;
                           letter-spacing:.07em;display:block;margin-bottom:5px;">Fecha fin</label>
            <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}"
                   style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #E5E3DC;font-size:13px;">
        </div>
        <div class="col-md-3">
            <label style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;
                           letter-spacing:.07em;display:block;margin-bottom:5px;">Joyero</label>
            <select name="joyero_id"
                    style="width:100%;padding:8px 10px;border-radius:8px;border:1px solid #E5E3DC;
                           font-size:13px;background:#fff;color:#1A1916;">
                <option value="">Todos</option>
                @foreach($joyeros as $joyero)
                    <option value="{{ $joyero->id }}"
                            {{ request('joyero_id') == $joyero->id ? 'selected' : '' }}>
                        {{ $joyero->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit"
                    style="flex:1;background:#ffa304;color:#fff;border:none;border-radius:8px;
                           font-size:13px;font-weight:500;padding:8px 14px;cursor:pointer;
                           display:inline-flex;align-items:center;justify-content:center;gap:5px;">
                <i class="bi bi-funnel"></i> Filtrar
            </button>
            <a href="{{ route('dashboard') }}"
               style="flex:1;background:#F8F7F4;color:#7A7870;border:1px solid #E5E3DC;
                      border-radius:8px;font-size:13px;font-weight:500;padding:8px 14px;
                      text-decoration:none;display:inline-flex;align-items:center;
                      justify-content:center;gap:5px;">
                <i class="bi bi-x-lg"></i> Limpiar
            </a>
        </div>
    </div>
</form>

{{-- Tarjetas resumen --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-md">
        <div style="background:#fff;border:1px solid #E5E3DC;border-radius:12px;padding:18px;
                    box-shadow:0 2px 8px rgba(0,0,0,.05);">
            <div style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;
                         letter-spacing:.07em;margin-bottom:8px;">Total órdenes</div>
            <div style="font-size:32px;font-weight:700;color:#1A1916;line-height:1;">{{ $totalOrders }}</div>
            <div style="font-size:11px;color:#7A7870;margin-top:4px;">registradas</div>
        </div>
    </div>

    <div class="col-6 col-md">
        <a href="{{ route('orders.index', ['status'=>'en_proceso']) }}" style="text-decoration:none;">
            <div style="background:#fff;border:1px solid #E5E3DC;border-radius:12px;padding:18px;
                        box-shadow:0 2px 8px rgba(0,0,0,.05);transition:box-shadow .15s;"
                 onmouseover="this.style.boxShadow='0 4px 16px rgba(27,63,160,.12)'"
                 onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,.05)'">
                <div style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;
                             letter-spacing:.07em;margin-bottom:8px;">En proceso</div>
                <div style="font-size:32px;font-weight:700;color:#1B3FA0;line-height:1;">{{ $enProceso }}</div>
                <div style="font-size:11px;color:#7A7870;margin-top:4px;">activas</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md">
        <a href="{{ route('orders.index', ['status'=>'terminado']) }}" style="text-decoration:none;">
            <div style="background:#fff;border:1px solid #E5E3DC;border-radius:12px;padding:18px;
                        box-shadow:0 2px 8px rgba(0,0,0,.05);transition:box-shadow .15s;"
                 onmouseover="this.style.boxShadow='0 4px 16px rgba(30,122,90,.12)'"
                 onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,.05)'">
                <div style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;
                             letter-spacing:.07em;margin-bottom:8px;">Terminadas</div>
                <div style="font-size:32px;font-weight:700;color:#1E7A5A;line-height:1;">{{ $terminadas }}</div>
                <div style="font-size:11px;color:#7A7870;margin-top:4px;">listas para entregar</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md">
        <a href="{{ route('orders.index', ['status'=>'entregado']) }}" style="text-decoration:none;">
            <div style="background:#fff;border:1px solid #E5E3DC;border-radius:12px;padding:18px;
                        box-shadow:0 2px 8px rgba(0,0,0,.05);transition:box-shadow .15s;"
                 onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,.10)'"
                 onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,.05)'">
                <div style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;
                             letter-spacing:.07em;margin-bottom:8px;">Entregadas</div>
                <div style="font-size:32px;font-weight:700;color:#5F5E5A;line-height:1;">{{ $entregadas }}</div>
                <div style="font-size:11px;color:#7A7870;margin-top:4px;">completadas</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md">
        <a href="{{ route('orders.index', ['status'=>'cancelado']) }}" style="text-decoration:none;">
            <div style="background:#fff;border:1px solid #E5E3DC;border-radius:12px;padding:18px;
                        box-shadow:0 2px 8px rgba(0,0,0,.05);transition:box-shadow .15s;"
                 onmouseover="this.style.boxShadow='0 4px 16px rgba(163,45,45,.12)'"
                 onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,.05)'">
                <div style="font-size:10px;font-weight:600;color:#7A7870;text-transform:uppercase;
                             letter-spacing:.07em;margin-bottom:8px;">Canceladas</div>
                <div style="font-size:32px;font-weight:700;color:#A32D2D;line-height:1;">{{ $canceladas }}</div>
                <div style="font-size:11px;color:#7A7870;margin-top:4px;">este período</div>
            </div>
        </a>
    </div>

</div>

{{-- Contenido principal --}}
<div class="row g-3">

    {{-- Notas recientes --}}
    <div class="col-md-8">
        <div style="background:#fff;border:1px solid #E5E3DC;border-radius:14px;overflow:hidden;
                    box-shadow:0 2px 8px rgba(0,0,0,.05);">

            {{-- Header --}}
            <div style="display:flex;align-items:center;justify-content:space-between;
                        padding:14px 20px;border-bottom:1px solid #E5E3DC;">
                <span style="font-size:13px;font-weight:600;color:#1A1916;">
                    <i class="bi bi-clock-history me-2" style="color:#1B3FA0;"></i>Notas recientes
                </span>
                <a href="{{ route('orders.index') }}"
                   style="font-size:12px;color:#1B3FA0;text-decoration:none;font-weight:500;
                          display:inline-flex;align-items:center;gap:4px;">
                    Ver todas <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            {{-- Lista --}}
            @forelse($recentOrders as $order)
            @php
                $est = $estados[$order->status] ?? $estados['en_proceso'];
                $tipos = [
                    'reparacion' => ['bg'=>'#FAECE7','color'=>'#993C1D'],
                    'hechura'    => ['bg'=>'#EEF2FD','color'=>'#1B3FA0'],
                    'venta'      => ['bg'=>'#EDFAF4','color'=>'#1E7A5A'],
                ];
                $tipo = $tipos[$order->service_type] ?? ['bg'=>'#F1EFE8','color'=>'#5F5E5A'];
            @endphp
            <div style="display:flex;align-items:center;justify-content:space-between;
                        padding:14px 20px;border-bottom:1px solid #E5E3DC;transition:background .12s;"
                 onmouseover="this.style.background='#F9F8F5'"
                 onmouseout="this.style.background='transparent'">

                {{-- Izquierda --}}
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:36px;height:36px;border-radius:50%;background:#EEF2FD;color:#1B3FA0;
                                font-size:13px;font-weight:600;flex-shrink:0;
                                display:flex;align-items:center;justify-content:center;">
                        {{ strtoupper(substr($order->customer->name ?? 'N', 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-weight:500;font-size:13px;color:#1A1916;">
                            {{ $order->customer->name ?? 'Sin cliente' }}
                            @if($order->is_urgent)
                                <span style="background:#FCEBEB;color:#A32D2D;font-size:10px;font-weight:600;
                                             padding:1px 6px;border-radius:10px;margin-left:5px;vertical-align:middle;">
                                    Urgente
                                </span>
                            @endif
                        </div>
                        <div style="font-size:11px;color:#7A7870;margin-top:2px;display:flex;align-items:center;gap:6px;">
                            <span style="background:{{ $tipo['bg'] }};color:{{ $tipo['color'] }};
                                         padding:1px 7px;border-radius:20px;font-weight:600;">
                                {{ ucfirst($order->service_type) }}
                            </span>
                            <span><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($order->delivery_date)->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Derecha --}}
                <div style="display:flex;align-items:center;gap:10px;flex-shrink:0;">
                    <span style="font-weight:600;font-size:13px;">${{ number_format($order->total, 2) }}</span>
                    <span style="background:{{ $est['bg'] }};color:{{ $est['color'] }};font-size:11px;
                                 font-weight:600;padding:4px 10px;border-radius:20px;white-space:nowrap;
                                 display:inline-flex;align-items:center;gap:4px;">
                        <i class="bi {{ $est['icon'] }}"></i>
                        {{ $est['label'] }}
                    </span>
                    <a href="{{ route('orders.show', $order) }}"
                       style="color:#B4B2A9;font-size:16px;text-decoration:none;
                              transition:color .12s;"
                       onmouseover="this.style.color='#1B3FA0'"
                       onmouseout="this.style.color='#B4B2A9'">
                        <i class="bi bi-arrow-right-circle"></i>
                    </a>
                </div>

            </div>
            @empty
            <div style="padding:50px 20px;text-align:center;color:#7A7870;">
                <i class="bi bi-journal-x" style="font-size:36px;color:#D3D1C7;display:block;margin-bottom:10px;"></i>
                No hay órdenes registradas
            </div>
            @endforelse

        </div>
    </div>

    {{-- Panel lateral: Entregas próximas --}}
<div class="col-md-4">
    <div style="background:#fff;border:1px solid #E5E3DC;border-radius:14px;overflow:hidden;
                box-shadow:0 2px 8px rgba(0,0,0,.05);">

        {{-- Header --}}
        <div style="padding:14px 20px;border-bottom:1px solid #E5E3DC;">
            <span style="font-size:13px;font-weight:600;color:#1A1916;">
                <i class="bi bi-calendar-check me-2" style="color:#1B3FA0;"></i>Entregas próximas
            </span>
        </div>

        {{-- Lista --}}
        <div style="padding:4px 0;">
            @forelse($proximasEntregas as $order)
            @php
                $entrega = \Carbon\Carbon::parse($order->delivery_date);
                $hoy     = \Carbon\Carbon::today();
                $dias    = $hoy->diffInDays($entrega, false);
                $entBg   = $dias == 0 ? '#FFF8E6' : ($dias < 0 ? '#FCEBEB' : 'transparent');
            @endphp

            {{-- Mostar Ordenes --}}
            <a href="{{ route('orders.show', $order) }}"
               style="display:flex;align-items:center;justify-content:space-between;
                      padding:12px 20px;border-bottom:1px solid #E5E3DC;
                      background:{{ $entBg }};
                      text-decoration:none;color:inherit;cursor:pointer;
                      transition:all .12s;"
               onmouseover="this.style.background='#F9F8F5'"
               onmouseout="this.style.background='{{ $entBg }}'">

                {{-- Info --}}
                <div>
                    <div style="font-weight:500;font-size:13px;color:#1A1916;">
                        {{ $order->customer->name }}
                    </div>
                    <div style="font-size:11px;color:#7A7870;margin-top:2px;">
                        {{ ucfirst($order->service_type) }}
                    </div>
                </div>

                {{-- Fecha --}}
                <div style="text-align:right;">
                    @if($dias == 0)
                        <span style="background:#FFF8E6;color:#92620A;font-size:11px;font-weight:600;
                                     padding:3px 9px;border-radius:20px;">
                            Hoy
                        </span>
                    @elseif($dias < 0)
                        <span style="background:#FCEBEB;color:#A32D2D;font-size:11px;font-weight:600;
                                     padding:3px 9px;border-radius:20px;">
                            {{ $entrega->format('d/m') }}
                        </span>
                    @else
                        <span style="background:#EEF2FD;color:#1B3FA0;font-size:11px;font-weight:600;
                                     padding:3px 9px;border-radius:20px;">
                            {{ $entrega->format('d/m') }}
                        </span>
                    @endif
                </div>

            </a>

            @empty
            <div style="padding:40px 20px;text-align:center;color:#7A7870;font-size:13px;">
                <i class="bi bi-calendar-check" style="font-size:28px;color:#D3D1C7;display:block;margin-bottom:8px;"></i>
                Sin entregas próximas
            </div>
            @endforelse
            </div>
        </div>
    </div>
</div>

@endsection