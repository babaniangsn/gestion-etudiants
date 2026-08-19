@extends('layouts.guest')

@section('titre', 'Connexion')

@section('contenu')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .position-relative {
        position: relative;
    }

    #eye {
        position: absolute;
        left: calc(100% - 30px);
        top: 50%;
        transform: translateY(-160%);
    }

     .register-header {
        /* background: rgba(255, 255, 255, .08); */
        padding: 20px 30px;
        margin-bottom: 20px;
        text-align: center;
        color: #fff;
    }

    .register-header h2 {
        font-weight: 700;
        margin-bottom: 3px;
    }

    .register-header p {
        margin: 0;
        opacity: .85;
    }
</style>
<div class="register-header">

    <i class="fa-solid fa-user-graduate fa-3x mb-3"></i>

    <h2>Connexion</h2>

</div>
<!-- <h2 class="text-center text-white mb-4">Connexion</h2> -->

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $erreur)
        <li>{{ $erreur }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <!-- <label class="form-label">Email</label> -->
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="Email">
    </div>

    <div class="mb-3">
        <!-- <label class="form-label">Mot de passe</label> -->
        <input type="password" name="password" id="password" class="form-control" required placeholder="Mot de passe">
        <i id="eye" class="fa-solid fa-eye md-3" onclick="masque(this)" style="position: relative; "></i>

    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label text-white" for="remember">Se souvenir de moi</label>
    </div>

    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
</form>

<p class="text-center mt-3 mb-0 text-white">
    Pas encore de compte (étudiant ou professeur) ?
    <a href="{{ route('register') }}" class="text-decoration-none">S'inscrire</a>
</p>
@endsection

<script>
    function masque(icon) {
        const pwd = document.getElementById("password");
        if (pwd.type === "password") {
            pwd.type = "text";
            icon.className = "fa-solid fa-eye-slash";
        } else {
            pwd.type = "password";
            icon.className = "fa-solid fa-eye";
        }
    }
</script>