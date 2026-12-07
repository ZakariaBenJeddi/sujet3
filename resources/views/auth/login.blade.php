@extends('layouts.guest')

@section('content')
    <div class="login-shell">
        <section class="login-aside">
            <p class="brand-mark">SGE</p>
            <h1>Système de gestion des employés</h1>
            <p>Pilotez les effectifs, les horaires, les congés et les évaluations depuis un seul espace de travail.</p>
            <ul>
                <li>Dossiers du personnel et départements</li>
                <li>Plannings hebdomadaires et heures travaillées</li>
                <li>Demandes de congés avec solde automatique</li>
                <li>Évaluations notées sur 20</li>
            </ul>
        </section>

        <section class="login-panel">
            <h2>Connexion</h2>
            <p class="lede">Espace réservé à l'équipe ressources humaines.</p>

            <form method="POST" action="{{ route('login') }}" class="stack">
                @csrf
                <x-field label="E-mail" name="email">
                    <input type="email" name="email" value="{{ old('email', 'admin@emsi.ma') }}" required autofocus autocomplete="username">
                </x-field>
                <x-field label="Mot de passe" name="password">
                    <input type="password" name="password" required autocomplete="current-password">
                </x-field>
                <label class="check">
                    <input type="checkbox" name="remember" value="1">
                    <span>Rester connecté</span>
                </label>
                <button class="btn btn-primary" type="submit">Se connecter</button>
            </form>

            <p class="hint">Compte de démonstration : <strong>admin@emsi.ma</strong> / <strong>password</strong></p>
        </section>
    </div>
@endsection
