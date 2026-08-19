<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professeur — @yield('titre', 'Tableau de bord')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
    .navbar {
        background: #001844;
    }
</style>
<body>
    <nav class="navbar navbar-dark mb-4 fixed-top">
        <div class="container">
            <span class="navbar-brand"><b>Mon Espace</b></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="container" style="margin-top: 80px;">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('contenu')
    </div>
</body>
</html>
