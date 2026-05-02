@extends('layouts.auth')

@section('title', 'Iniciar Sesión')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #e4e8f0);
    }

    .auth-wrapper {
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-card {
        width: 100%;
        max-width: 420px;
        background: #fff;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .auth-title {
        font-size: 26px;
        font-weight: 700;
        text-align: center;
    }

    .auth-subtitle {
        font-size: 14px;
        color: #6c757d;
        text-align: center;
        margin-bottom: 30px;
    }

    .form-control {
        border: none;
        border-bottom: 2px solid #e0e0e0;
        border-radius: 0;
    }

    .form-control:focus {
        border-bottom: 2px solid #ff9800;
        box-shadow: none;
    }

    .btn-login {
        background: #ff9800;
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-login:hover {
        background: #e68900;
    }

    .logo {
        text-align: center;
        margin-bottom: 15px;
    }

    .logo img {
        width: 60px;
        border-radius: 10px;
    }
</style>

<div class="container auth-wrapper">

    <div class="auth-card">

        {{-- Logo --}}
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>

        {{-- Título --}}
        <div class="auth-title">Bienvenido</div>
        <div class="auth-subtitle">Inicia sesión para continuar</div>

        {{-- Formulario --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-4">
                <label class="mb-1 fw-semibold" style="font-size:13px;">
                    <i class="bi bi-envelope"></i> Correo electrónico
                </label>

                <input type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="ejemplo@correo.com"
                    required>

                @error('email')
                    <div class="text-danger mt-1" style="font-size:13px;">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="mb-1 fw-semibold" style="font-size:13px;">
                    <i class="bi bi-lock"></i> Contraseña
                </label>

                <input type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="••••••••"
                    required>

                @error('password')
                    <div class="text-danger mt-1" style="font-size:13px;">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Recordarme --}}
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember">
                <label class="form-check-label" style="font-size:13px;">
                    Recordarme
                </label>
            </div>

            {{-- Botón --}}
            <div class="d-grid">
                <button type="submit" class="btn btn-login">
                    Iniciar sesión
                </button>
            </div>

        </form>

    </div>

</div>

@endsection