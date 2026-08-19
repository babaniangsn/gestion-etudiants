@extends('layouts.admin')

@section('titre', 'Ajouter un étudiant')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-user-plus text-primary"></i>
                    Ajouter un étudiant
                </h2>

                <p class="text-muted mb-0">
                    Remplissez les informations pour enregistrer un nouvel étudiant.
                </p>
            </div>

            <a href="{{ route('admin.etudiants.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-left"></i>
                Retour
            </a>

        </div>
    </div>

    <!-- Formulaire -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route('admin.etudiants.store') }}"
                  enctype="multipart/form-data">

                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $erreur)
                                <li>{{ $erreur }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row g-4">

                    <!-- Nom -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-user text-primary"></i>
                            Nom
                        </label>

                        <input type="text"
                               name="nom"
                               class="form-control"
                               value="{{ old('nom') }}"
                               required>
                    </div>

                    <!-- Prénom -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-user text-primary"></i>
                            Prénom
                        </label>

                        <input type="text"
                               name="prenom"
                               class="form-control"
                               value="{{ old('prenom') }}"
                               required>
                    </div>

                    <!-- Classe -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-users text-success"></i>
                            Classe
                        </label>

                        <select name="niveau_id" class="form-select">

                            <option value="">-- Choisir une classe --</option>

                            @foreach($niveaux as $niveau)

                                <option value="{{ $niveau->id }}"
                                    {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                    {{ $niveau->nom }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <!-- Date naissance -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calendar-days text-danger"></i>
                            Date de naissance
                        </label>

                        <input type="date"
                               name="date_naissance"
                               class="form-control"
                               value="{{ old('date_naissance') }}">
                    </div>

                    <!-- Téléphone -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-phone text-success"></i>
                            Téléphone
                        </label>

                        <input type="text"
                               name="telephone"
                               class="form-control"
                               value="{{ old('telephone') }}">
                    </div>

                    <!-- Adresse -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-location-dot text-warning"></i>
                            Adresse
                        </label>

                        <input type="text"
                               name="adresse"
                               class="form-control"
                               value="{{ old('adresse') }}">
                    </div>

                    <!-- Photo -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-image text-info"></i>
                            Photo
                        </label>

                        <input type="file"
                               name="photo"
                               class="form-control">
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-envelope text-primary"></i>
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               required>
                    </div>

                    <!-- Mot de passe -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-lock text-danger"></i>
                            Mot de passe
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               required>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.etudiants.index') }}"
                       class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="fa-solid fa-xmark"></i>
                        Annuler
                    </a>

                    <button type="submit"
                            class="btn btn-primary rounded-pill px-4">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Enregistrer
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<style>

.card{
    border-radius:18px;
}

.form-control,
.form-select{
    height:48px;
    border-radius:10px;
}

.form-control:focus,
.form-select:focus{
    border-color:#0d6efd;
    box-shadow:0 0 0 .15rem rgba(13,110,253,.15);
}

label{
    margin-bottom:8px;
    font-weight:600;
}

.btn{
    min-width:150px;
}

</style>

@endsection