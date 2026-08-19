<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre', 'Gestion Etudiant')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background: linear-gradient(45deg, rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.7)),
        url("{{ asset('images/fond.avif') }}");
        background-size: cover;
        background-position: center;
    }
</style>

<body class="bg-primary-800">
    <div class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <div class="card shadow-sm" style="width: 100%; max-width: 480px; border-radius:30px; background-color: #20006671; border: 1px solid #6f6f6f;">
            <div class="card-body p-4">
                @yield('contenu')
            </div>
        </div>
    </div>
</body>

</html>