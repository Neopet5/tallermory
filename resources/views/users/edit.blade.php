@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')

<div class="d-flex align-items-end justify-content-between mb-4">
    <div class="d-flex align-items-center gap-3">

        <a href="{{ route('users.index') }}"
            style="width:36px;height:36px;border-radius:9px;background:#fff;
            border:1px solid #E5E3DC; color:#7A7870;
            display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-arrow-left"></i>
        </a>

        <div>
            <h1 class="fw-bold mb-1"
                style="font-family:'Syne',sans-serif;font-size:28px;">
                Editar Usuario
            </h1>
            <p class="text-muted mb-0" style="font-size:13px;">
                Modificar la información del usuario
            </p>
        </div>
    </div>
</div>

<div style="background:#fff;border:1px solid #E5E3DC; border-radius:14px;
            padding:24px;max-width:600px;
            box-shadow:0 4px 16px rgba(0,0,0,.06);">

<form action="{{ route('users.update', $user) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- Nombre --}}
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="name"
            value="{{ old('name', $user->name) }}"
            class="form-control">
    </div>

    {{-- Usuario --}}
    <div class="mb-3">
        <label class="form-label">Usuario</label>
        <input type="text" name="nombre"
            value="{{ old('nombre', $user->nombre) }}"
            class="form-control">
    </div>

    {{-- Email --}}
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email"
            value="{{ old('email', $user->email) }}"
            class="form-control">
    </div>

    {{-- Rol --}}
    <div class="mb-3">
        <label class="form-label">Rol</label>
        <select name="role" class="form-control">
            <option value="administrador" {{ $user->role == 'administrador' ? 'selected' : '' }}>
                Administrador
            </option>
            <option value="joyero" {{ $user->role == 'joyero' ? 'selected' : '' }}>
                Joyero
            </option>
            <option value="cajero" {{ $user->role == 'cajero' ? 'selected' : '' }}>
                Cajero
            </option>
        </select>
    </div>

    {{-- Password --}}
    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password"
            placeholder="Opcional"
            class="form-control">
    </div>

    {{-- Botón --}}
    <button type="submit"
        style="background:#ffa304;color:#fff;border:none;
        padding:10px 22px; border-radius:10px;">
        Actualizar
    </button>

</form>
</div>

@endsection