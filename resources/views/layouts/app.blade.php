<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- PESTAÑA DEL NAVEGADOR --}}
    <title>@yield('title', 'Joyería Mory — Sistema de Notas')</title>

    {{-- FAVICON (ícono de pestaña) --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- Bootstrap + Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary:#ffa304;
            --accent:#0022ff;
            --surface:#F8F7F4;
            --border:#E5E3DC;
            --text:#1A1916;
            --muted:#7A7870;
        }

        body {
            font-family:'Inter',sans-serif;
            background:var(--surface);
            margin:0;
        }

        .topbar {
            background:var(--primary);
            height:60px;
            display:flex;
            align-items:center;
            padding:0 24px;
            gap:16px;
        }

        .topbar-brand {
            display:flex;
            align-items:center;
            gap:10px;
            text-decoration:none;
        }

        .topbar-brand img {
            width:36px;
            border-radius:8px;
        }

        .topbar-brand-name {
            font-family:'Syne',sans-serif;
            font-weight:800;
            color:#fff;
        }

        .topbar-nav {
            display:flex;
            gap:6px;
            margin-left:20px;
        }

        .topbar-nav a {
            color:#fff;
            text-decoration:none;
            padding:6px 12px;
            border-radius:8px;
            display:flex;
            align-items:center;
            gap:6px;
        }

        .topbar-nav a:hover,
        .topbar-nav a.active {
            background:rgba(255,255,255,0.2);
        }

        .topbar-right {
            margin-left:auto;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .topbar-avatar {
            width:34px;
            height:34px;
            border-radius:50%;
            background:var(--accent);
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:13px;
            font-weight:600;
            cursor:pointer;
        }

        .main-content {
            padding:30px;
        }

        .role-badge {
            display:inline-block;
            font-size:11px;
            padding:3px 8px;
            border-radius:6px;
            margin-top:4px;
            font-weight:600;
        }

        /* Colores por rol */
        .role-admin { background:#ff4d4f; color:white; }
        .role-joyero { background:#722ed1; color:white; }
        .role-cajero { background:#13c2c2; color:white; }
        .role-default { background:#999; color:white; }

    </style>
</head>
<body>

<nav class="topbar">

    {{-- LOGO --}}
    <a href="{{ url('/') }}" class="topbar-brand">
        <img src="{{ asset('images/logo.png') }}">
        <span class="topbar-brand-name">Inicio</span>
    </a>

    {{-- MENÚ --}}
    <div class="topbar-nav">

        <a href="{{ url('/dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('orders.index') }}">
            <i class="bi bi-journal-text"></i> Notas
        </a>

        <a href="{{ route('customers.index') }}">
            <i class="bi bi-people"></i> Clientes
        </a>
 
        {{-- SOLO ADMIN --}}
        @auth
            @if(strtolower(auth()->user()->role->name ?? auth()->user()->role) === 'administrador')
                <a href="{{ url('/users') }}">
                    <i class="bi bi-person-badge"></i> Usuarios
                </a>
            @endif
        @endauth
    </div>

    {{-- LADO DERECHO --}}
    <div class="topbar-right">

        @auth
        @php
            $user = auth()->user();
            $name = $user->name;

            $initials = collect(explode(' ', $name))
                ->map(fn($n) => strtoupper(substr($n, 0, 1)))
                ->take(2)
                ->implode('');

            $role = $user->role->name ?? $user->role ?? 'Usuario';

            $roleClass = match(strtolower($role)) {
                'administrador' => 'role-admin',
                'joyero' => 'role-joyero',
                'cajero' => 'role-cajero',
                default => 'role-default'
            };
        @endphp

        <div class="dropdown">
            <div class="topbar-avatar dropdown-toggle" data-bs-toggle="dropdown">
                {{ $initials }}
            </div>

            <ul class="dropdown-menu dropdown-menu-end">

                <li class="px-3 py-2">
                    <div style="font-weight:600;">{{ $name }}</div>

                    <div class="role-badge {{ $roleClass }}">
                        {{ $role }}
                    </div>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item">
                            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                        </button>
                    </form>
                </li>

            </ul>
        </div>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="btn btn-light btn-sm">
                <i class="bi bi-box-arrow-in-right"></i>
            </a>
        @endguest

    </div>

</nav>

<div class="main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>