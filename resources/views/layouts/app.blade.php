<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tableau de bord') — SGE</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230c1b33'/%3E%3Cpath d='M18 42V22h8.5c5.2 0 8.4 2.8 8.4 7.1 0 4.4-3.2 7.2-8.4 7.2H24.2V42H18zm6.2-10.6h2.1c2.4 0 3.8-1.2 3.8-3.3s-1.4-3.2-3.8-3.2h-2.1v6.5zM38 42V22h6.1v20H38z' fill='white'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
@php
    $name = auth()->user()->name;
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $initials = mb_strtoupper(mb_substr($parts[0] ?? 'R', 0, 1).mb_substr($parts[1] ?? 'H', 0, 1));
@endphp
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">SGE</span>
            <span>
                <strong>Gestion RH</strong>
                <small>Employés &amp; organisation</small>
            </span>
        </a>

        <nav class="nav" aria-label="Navigation principale">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1v-9.5Z"/></svg>
                Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('employees.*', 'departments.*') ? 'is-active' : '' }}" href="{{ route('employees.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11a3 3 0 1 0-3-3 3 3 0 0 0 3 3Zm6.5 1.2a2.6 2.6 0 1 0-2.6-2.6 2.6 2.6 0 0 0 2.6 2.6ZM3.5 19.2V18a3.2 3.2 0 0 1 3.2-3.2h4.6A3.2 3.2 0 0 1 14.5 18v1.2M14 14.8h2.2A3.3 3.3 0 0 1 19.5 18v1.2"/></svg>
                Employés
            </a>
            <a class="nav-link {{ request()->routeIs('schedules.*') ? 'is-active' : '' }}" href="{{ route('schedules.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3v2M17 3v2M4.5 8h15M6 5h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg>
                Horaires
            </a>
            <a class="nav-link {{ request()->routeIs('leaves.*') ? 'is-active' : '' }}" href="{{ route('leaves.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3h8v3H8zM6 6h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Zm3 6h6"/></svg>
                Congés
            </a>
            <a class="nav-link {{ request()->routeIs('evaluations.*') ? 'is-active' : '' }}" href="{{ route('evaluations.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.2 4.6L19 8.2l-3.5 3.4.8 4.9L12 14.2 7.7 16.5l.8-4.9L5 8.2l4.8-.6L12 3Z"/></svg>
                Évaluations
            </a>
        </nav>

        <div class="sidebar-foot">
            <span>Projet POD</span>
            <strong>Système de gestion des employés</strong>
        </div>
    </aside>

    <div class="overlay" id="overlay"></div>

    <div class="main">
        <header class="topbar">
            <button class="icon-btn" id="menu-toggle" type="button" aria-label="Ouvrir le menu">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <div class="topbar-title">@yield('title', 'Tableau de bord')</div>
            <div class="user-chip">
                <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                <span class="user-meta">
                    <strong>{{ $name }}</strong>
                    <small>{{ auth()->user()->email }}</small>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm" type="submit">Déconnexion</button>
                </form>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="toast toast-success" role="status">
                    <p>{{ session('success') }}</p>
                    <button type="button" data-dismiss aria-label="Fermer">×</button>
                </div>
            @endif
            @if (session('error'))
                <div class="toast toast-error" role="alert">
                    <p>{{ session('error') }}</p>
                    <button type="button" data-dismiss aria-label="Fermer">×</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<div class="modal" id="confirm-modal" hidden>
    <div class="modal-backdrop" data-close></div>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
        <h2 id="confirm-title">Confirmer</h2>
        <p id="confirm-message"></p>
        <form id="confirm-form" method="POST">
            @csrf
            <input type="hidden" name="_method" id="confirm-method" value="DELETE">
            <div class="modal-actions">
                <button class="btn btn-ghost" id="confirm-cancel" type="button" data-close>Retour</button>
                <button class="btn btn-danger" id="confirm-submit" type="submit">Confirmer</button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
