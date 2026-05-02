@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')

{{-- HEADER --}}
<div class="d-flex align-items-center justify-content-between mb-4">

    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('customers.index') }}"
            style="width:38px;height:38px;border-radius:10px;background:#fff;
            border:1px solid #E5E3DC;color:#7A7870;
            display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-arrow-left"></i>
        </a>

        <div>
            <h1 class="fw-bold mb-1"
                style="font-family:'Syne',sans-serif;font-size:28px;">
                Editar Cliente
            </h1>

            <p class="text-muted mb-0" style="font-size:13px;">
                {{ $customer->name }}
            </p>
        </div>
    </div>

</div>


{{-- CARD GRANDE --}}
<div style="max-width:900px;">


    <div style="background:#fff;border:1px solid #E5E3DC;border-radius:16px;
        padding:28px;box-shadow:0 6px 18px rgba(0,0,0,0.05);">

        <form method="POST" action="{{ route('customers.update', $customer->id) }}">
            @csrf
            @method('PUT')

            {{-- GRID --}}
            <div class="row">

                {{-- NOMBRE --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text"
                        name="name"
                        value="{{ old('name', $customer->name) }}"
                        class="form-control">
                </div>

                {{-- TELÉFONO --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text"
                        name="phone"
                        value="{{ old('phone', $customer->phone) }}"
                        class="form-control">
                </div>

            </div>

            {{-- BOTONES --}}
            <div class="d-flex justify-content-end gap-2 mt-3">

                <a href="{{ route('customers.index') }}"
                    class="btn"
                    style="background:#F8F7F4;color:#7A7870;
                    border:1px solid #E5E3DC;">
                    Cancelar
                </a>

                <button type="submit"
                    class="btn"
                    style="background:#ffa304;color:#fff;">
                    Guardar cambios
                </button>

            </div>

        </form>

    </div>

</div>

@endsection