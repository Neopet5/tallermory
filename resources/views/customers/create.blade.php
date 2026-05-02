@extends('layouts.app')

@section('title','Nuevo Cliente')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #e4e8f0);
    }

    .form-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card-custom {
        width: 100%;
        max-width: 700px;
        border-radius: 16px;
        padding: 40px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .title {
        font-weight: 700;
        font-size: 26px;
        margin-bottom: 5px;
    }

    .subtitle {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 30px;
    }

    .form-control {
        border: none;
        border-bottom: 2px solid #e0e0e0;
        border-radius: 0;
        padding-left: 0;
        box-shadow: none;
    }

    .form-control:focus {
        border-bottom: 2px solid #ff9800;
        box-shadow: none;
    }

    .btn-primary-custom {
        background: #ff9800;
        border: none;
        padding: 12px;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-primary-custom:hover {
        background: #e68900;
    }

    .icon-label {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .back-link {
        font-size: 14px;
        color: #6c757d;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 20px;
    }

    .back-link:hover {
        color: #ff9800;
    }
</style>

<div class="container form-wrapper">

    <div class="card-custom">

        {{-- Botón regresar --}}
        <a href="{{ route('customers.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Volver a inicio
        </a>

        {{-- Título --}}
        <div class="title">Nuevo Cliente</div>
        <div class="subtitle">Registra un cliente en el sistema</div>

        {{-- Formulario --}}
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf

            {{-- Nombre --}}
            <div class="mb-4">
                <label class="icon-label">
                    <i class="bi bi-person"></i> Nombre completo
                </label>
                <input 
                    type="text" 
                    name="name" 
                    class="form-control" 
                    placeholder="Ej. Pedro López"
                    required
                >
            </div>

            {{-- Teléfono --}}
            <div class="mb-4">
                <label class="icon-label">
                    <i class="bi bi-telephone"></i> Teléfono
                </label>
                <input 
                    type="text" 
                    name="phone" 
                    class="form-control" 
                    placeholder="Ej. 722 321 5462"
                    required
                >
            </div>

            {{-- Botón guardar --}}
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary-custom">
                    Guardar Cliente
                </button>
            </div>

        </form>

    </div>

</div>

@endsection