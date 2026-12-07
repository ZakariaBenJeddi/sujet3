<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page introuvable — SGE</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body class="guest-body">
    <main class="login-panel">
        <p class="brand-mark">SGE</p>
        <h1>Page introuvable</h1>
        <p>Cette adresse ne correspond à aucune page de l'application.</p>
        <a class="btn btn-primary" href="{{ url('/') }}">Retour à l'accueil</a>
    </main>
</body>
</html>
