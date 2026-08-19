<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — @yield('titre', 'Tableau de bord')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    <style>
        body{
            background:#f8fafc;
            overflow-x:hidden;
        }
        
        /* Sidebar */
        .liens{
            width:260px;
            min-height:95vh;
            background:#0f172a;
            border-radius:20px;
            padding:15px 0;
            box-shadow:0 10px 25px rgba(0,0,0,.15);
            flex-shrink:0;
        }
        
        /* Logo */
        .logo{
            text-align:center;
            padding-bottom:20px;
            margin-bottom:20px;
            border-bottom:1px solid rgba(255,255,255,.1);
        }
        
        .logo i{
            font-size:45px;
            color:#3b82f6;
        }
        
        .logo h4{
            color:white;
            margin-top:10px;
            margin-bottom:0;
            font-weight:bold;
        }
        
        .logo small{
            color:#94a3b8;
        }
        
        /* Liens */
        
        .liens .nav-link{
            display:flex;
            align-items:center;
            gap:15px;
            
            margin:8px 12px;
            padding:12px 18px;
            
            color:#cbd5e1;
            
            border-radius:12px;
            
            transition:.3s;
            
            font-size:18px;
            
            text-decoration:none;
        }
        
        .liens .nav-link i{
            width:22px;
            text-align:center;
            font-size:18px;
        }
        
        /* Survol */
        
        .liens .nav-link:hover{
            background:#1e293b;
            color:white!important;
        }
        
        /* Lien actif */
        
        .liens .nav-link.active{
            background:#2563eb;
            color:white!important;
            box-shadow:0 5px 15px rgba(37,99,235,.4);
        }
        
        /* Déconnexion */
        
        .deconnexion{
            width:90%;
            margin:auto;
            background:#dc2626!important;
            color:white!important;
            border:none!important;
            border-radius:12px!important;
            padding:10px;
            transition:.3s;
        }
        
        .deconnexion:hover{
            background:#b91c1c!important;
        }
        
        
        /* le main */
        
        
        /* Navbar */
        
        .navbar-admin{

            background:white;
            
            padding:18px 25px;
            
            border-radius:18px;
            
            box-shadow:0 8px 20px rgba(0,0,0,.08);
            
        }
        
        /* Barre de recherche */
        
        .search-box{
            
            position:relative;
            
        }
        
        .search-box input{
            
            width:250px;
            
            border-radius:25px;

            padding-left:40px;

        }
        
        .search-box i{
            
            position:absolute;
            
            left:15px;
            
            top:50%;
            
            transform:translateY(-50%);
            
            color:gray;
            
        }
        
        /* Profil */
        
        .admin-profile img{
            
            border:3px solid #2563eb;
            
        }
        .row{
            display:flex;
            flex-wrap:nowrap;
        }
        
        @media print {

    /* cacher tout ce qui ne doit pas être imprimé */
    .liens,
    .navbar-admin,
    .dropdown,
    .deconnexion,
    .btn,
    nav,
    footer {
        display: none !important;
    }

    body{
        background: #fff !important;
        margin:0;
        padding:0;
    }

    main{
        width:100% !important;
        margin:0 !important;
        padding:0 !important;
    }

    .container,
    .container-fluid,
    .card,
    .bg-white{
        box-shadow:none !important;
        border:none !important;
        width:100% !important;
    }

}
        </style>
</head>
<body>
    <div class="d-flex column flex-md-row">
        <!-- Menu latéral -->
        <nav class="liens text-white m-2">  
            <div class="logo">
                <i class="fa-solid fa-graduation-cap"></i>
                <h4>Gestion Étudiant</h4>
                <small>Administration</small>
            </div>
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-house"></i>
            <span>Tableau de bord</span>
             </a>
        
            <a class="nav-link {{ request()->routeIs('admin.etudiants.*') ? 'active' : '' }}"
            href="{{ route('admin.etudiants.index') }}">
            <i class="fa-solid fa-user-graduate"></i>
            <span>Étudiants</span>
            </a>
    
            <a class="nav-link {{ request()->routeIs('admin.professeurs.*') ? 'active' : '' }}"
            href="{{ route('admin.professeurs.index') }}">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span>Professeurs</span>
        </a>

        <a class="nav-link {{ request()->routeIs('admin.cours.*') ? 'active' : '' }}"
        href="{{ route('admin.cours.index') }}">
        <i class="fa-solid fa-book"></i>
        <span>Cours</span>
    </a>

    <a class="nav-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}"
        href="{{ route('admin.classes.index') }}">
        <i class="fa-solid fa-users"></i>
        <span>Classes</span>
    </a>

    <a class="nav-link {{ request()->routeIs('admin.departements.*') ? 'active' : '' }}"
        href="{{ route('admin.departements.index') }}">
        <i class="fa-solid fa-building"></i>
        <span>Départements</span>
    </a>

    <a class="nav-link {{ request()->routeIs('admin.notes.*') ? 'active' : '' }}"
        href="{{ route('admin.notes.index') }}">
        <i class="fa-solid fa-file-lines"></i>
        <span>Notes</span>
    </a>

    <a class="nav-link {{ request()->routeIs('admin.presences.*') ? 'active' : '' }}"
        href="{{ route('admin.presences.index') }}">
        <i class="fa-solid fa-circle-check"></i>
        <span>Présences</span>
    </a>

    <a class="nav-link {{ request()->routeIs('admin.emploi-du-temps.*') ? 'active' : '' }}"
    href="{{ route('admin.emploi-du-temps.index') }}">
        <i class="fa-solid fa-calendar-days"></i>
        <span>Emploi du temps</span>
    </a>

    <a class="nav-link {{ request()->routeIs('admin.paiements.*') ? 'active' : '' }}"
        href="{{ route('admin.paiements.index') }}">
        <i class="fa-solid fa-money-bill-wave"></i>
        <span>Paiements</span>
    </a>
    
    <a class="nav-link {{ request()->routeIs('admin.annees.*') ? 'active' : '' }}"
        href="{{ route('admin.annees.index') }}">
        <i class="fa-solid fa-calendar"></i>
        <span>Années scolaires</span>
    </a>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button class="deconnexion">
            <i class="fa-solid fa-right-from-bracket"></i>
            Déconnexion
        </button>
    </form>

</nav>

        

        <main class="flex-grow-1 p-4">
            
            <!-- Navbar -->
           

@if(session('success'))
<div class="alert alert-success">
    
    {{ session('success') }}
</div>
@endif

@yield('contenu')

</main>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

