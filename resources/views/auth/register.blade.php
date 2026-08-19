@extends('layouts.guest')

@section('titre', 'Inscription')

@section('contenu')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .position-relative {
        position: relative;
    }

    #eye {
        position: absolute;
        left: calc(100% - 30px);
        top: -10%;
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

    <h2>Créer un compte</h2>

    <p>Veuillez choisir votre rôle et remplir les champs suivants.</p>

</div>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $erreur)
        <li>{{ $erreur }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    {{-- Choix du rôle : étudiant ou professeur --}}
    <div class="mb-3">
        <!-- <label class="form-label text-white">S'inscrire en tant que :</label> -->
        <div class="btn-group w-100" role="group">
            <input type="radio" class="btn-check" name="role" id="role_etudiant" value="etudiant"
                {{ old('role', 'etudiant') == 'etudiant' ? 'checked' : '' }} onchange="basculerChamps()">
            <label class="btn btn-outline-primary" for="role_etudiant" style="border: 1px solid #ffffff; color: #ffffff;"><i class="fa-solid fa-user-graduate"></i> Étudiant</label>

            <input type="radio" class="btn-check" name="role" id="role_professeur" value="professeur"
                {{ old('role') == 'professeur' ? 'checked' : '' }} onchange="basculerChamps()">
            <label class="btn btn-outline-primary" for="role_professeur" style="border: 1px solid #ffffff; color: #ffffff;"><i class="fa-solid fa-chalkboard-user"></i> Professeur</label>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <!-- <label class="form-label">Nom</label> -->
            <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required placeholder="Nom">
        </div>
        <div class="col-md-6">
            <!-- <label class="form-label">Prénom</label> -->
            <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required placeholder="Prénom">
        </div>
        <div class="col-md-6">
            <!-- <label class="form-label">Email</label> -->
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="Email">
        </div>
        <div class="col-md-6">
            <!-- <label class="form-label">Téléphone</label> -->
            <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}" placeholder="Téléphone">
        </div>
        <div class="col-md-6">
            <!-- <label class="form-label">Mot de passe</label> -->
            <input type="password" name="password" id="password1" class="form-control" required placeholder="Mot de passe">
            <i id="eye" class="fa-solid fa-eye md-3" onclick="masque1(this)" style="position: relative; "></i>

        </div>
        <div class="col-md-6">
            <!-- <label class="form-label">Confirmer le mot de passe</label> -->
            <input type="password" name="password_confirmation" id="password2" class="form-control" required placeholder="Confirmer le mot de passe">
            <i id="eye" class="fa-solid fa-eye md-3" onclick="masque2(this)" style="position: relative; "></i>

        </div>
    </div>

    {{-- Champs spécifiques à l'étudiant --}}
    <div id="champs-etudiant" class="row g-3 mt-1">
        <div class="col-md-6">
            <!-- <label class="form-label">Classe</label> -->
            <select name="niveau_id" class="form-control">
                <option value="">-- Classe --</option>
                @foreach ($niveaux as $niveau)
                <option value="{{ $niveau->id }}" {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                    {{ $niveau->nom }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <!-- <label class="form-label">Date de naissance</label> -->
            <input type="date" name="date_naissance" class="form-control" value="{{ old('date_naissance') }}">
        </div>
    </div>

    {{-- Champs spécifiques au professeur --}}

    <div id="champs-professeur" class="row g-3 mt-1" style="display: none;">
        <div class="col-md-6">
            <!-- <label class="form-label">Cours</label> -->
            <select name="departement_id" class="form-control">
                <option value="">-- Départements --</option>
                @foreach ($departements as $departement)
                <option value="{{ $departement->id }}" {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
                    {{ $departement->nom }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <!-- <label class="form-label">Spécialité</label> -->
            <input type="text" name="specialite" class="form-control" value="{{ old('specialite') }}" placeholder="Spécialité">
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 mt-4">S'inscrire</button>
</form>

<p class="text-center mt-3 mb-0 text-white">
    Déjà inscrit ? <a href="{{ route('login') }}" class="text-decoration-none">Se connecter</a>
</p>

<script>
    // Affiche les champs étudiant ou professeur selon le rôle choisi
    function basculerChamps() {
        const estEtudiant = document.getElementById('role_etudiant').checked;
        document.getElementById('champs-etudiant').style.display = estEtudiant ? 'flex' : 'none';
        document.getElementById('champs-professeur').style.display = estEtudiant ? 'none' : 'flex';
    }
    // Initialise l'affichage au chargement de la page
    basculerChamps();

    function masque1(icon) {
        const pwd = document.getElementById("password1");
        if (pwd.type === "password") {
            pwd.type = "text";
            icon.className = "fa-solid fa-eye-slash";
        } else {
            pwd.type = "password";
            icon.className = "fa-solid fa-eye";
        }
    }

    function masque2(icon) {
        const pwd = document.getElementById("password2");
        if (pwd.type === "password") {
            pwd.type = "text";
            icon.className = "fa-solid fa-eye-slash";
        } else {
            pwd.type = "password";
            icon.className = "fa-solid fa-eye";
        }
    }
</script>
@endsection