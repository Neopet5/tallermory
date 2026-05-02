@extends('layouts.app')

@section('content')

<div class="container">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Añadir Usuario</h2>
            <small class="text-muted">Registrar nuevo usuario en el sistema</small>
        </div>

        <a href="{{ route('users.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    {{-- CARD --}}
    <div class="card border-0 shadow-sm" style="border-radius:16px;">
        <div class="card-body p-4">

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    {{-- NAME --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Usuario</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Ej. juan123"
                               value="{{ old('name') }}">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- NOMBRE --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre completo</label>
                        <input type="text"
                               name="nombre"
                               class="form-control"
                               placeholder="Ej. Juan Pérez"
                               value="{{ old('nombre') }}">
                        @error('nombre')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Correo electrónico</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="ejemplo@mail.com"
                               value="{{ old('email') }}">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Contraseña</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="********">
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- ROLE --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Rol</label>
                        <select name="role" class="form-select">
                            <option value="administrador">administrador</option>
                            <option value="cajero">cajero</option>
                            <option value="joyero">joyero</option>
                        </select>
                        @error('role')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                {{-- BOTONES --}}
                <div class="d-flex justify-content-end mt-4 gap-2">

                    <a href="{{ route('users.index') }}"
                       class="btn btn-light border">
                        Cancelar
                    </a>

                    <button type="submit"
                            class="btn"
                            style="background:#ffa304;color:#fff;border-radius:10px;">
                        <i class="bi bi-check-lg"></i> Guardar Usuario
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection