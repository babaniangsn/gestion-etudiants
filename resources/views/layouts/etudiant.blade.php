<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace — @yield('titre', 'Tableau de bord')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    a{
        color: black;
        text-decoration: none;
        border: 1px solid white;
        padding:  5px 10px;
        border-radius: 5px;

    } 
    .navbar{
        background: #001844;
    }
</style>
<body>
    <nav class="navbar navbar-dark mb-4 no-print fixed-top ">
        <div class="container">
            <span class="navbar-brand"><b>Mon Espace</b></span>
            <div>
                <a href="{{ route('etudiant.dashboard') }}" class="me-3 btn btn-sm btn-outline-light">Accueil</a>
                <a href="{{ route('etudiant.bulletin') }}" class="me-3 btn btn-sm btn-outline-light">Bulletin</a>
                <a href="{{ route('etudiant.profil') }}" class="me-3 btn btn-sm btn-outline-light">Profil</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Déconnexion</button>
                </form>
            </div>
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
