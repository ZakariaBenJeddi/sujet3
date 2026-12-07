<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accès refusé — SGE</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body class="guest-body">
    <main class="login-panel">
        <p class="brand-mark">SGE</p>
        <h1>Accès refusé</h1>
        <p>Votre compte n'est pas autorisé à effectuer cette opération.</p>
        <a class="btn btn-primary" href="{{ route('dashboard') }}">Retour au tableau de bord</a>
    </main>
</body>
</html>
