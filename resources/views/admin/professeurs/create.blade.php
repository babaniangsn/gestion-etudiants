@extends('layouts.admin')

@section('titre', 'Ajouter un professeur')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-user-plus text-primary"></i>
                    Ajouter un professeur
                </h2>
                <p class="text-muted mb-0">
                    Remplissez les informations ci-dessous pour enregistrer un nouveau professeur.
                </p>
            </div>

            <a href="{{ route('admin.professeurs.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-left"></i>
                Retour
            </a>

        </div>
    </div>

    <!-- Formulaire -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            @if ($errors->any())
                <div class="alert alert-danger rounded-3">
                    <strong>
                        <i class="fa-solid fa-circle-exclamation"></i>
                        Veuillez corriger les erreurs suivantes :
                    </strong>

                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $erreur)
                            <li>{{ $erreur }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('admin.professeurs.store') }}"
                  enctype="multipart/form-data">

                @csrf

                <div class="row g-4">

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

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-book text-primary"></i>
                            Spécialité
                        </label>

                        <input type="text"
                               name="specialite"
                               class="form-control"
                               value="{{ old('specialite') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-building text-primary"></i>
                            Département
                        </label>

                        <select name="departement_id" class="form-select">
                            <option value="">-- Choisir un département --</option>

                            @foreach($departements as $departement)
                                <option value="{{ $departement->id }}"
                                    {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
                                    {{ $departement->nom }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-phone text-primary"></i>
                            Téléphone
                        </label>

                        <input type="text"
                               name="telephone"
                               class="form-control"
                               value="{{ old('telephone') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-image text-primary"></i>
                            Photo
                        </label>

                        <input type="file"
                               name="photo"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-envelope text-primary"></i>
                            Adresse e-mail
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-lock text-primary"></i>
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

                    <a href="{{ route('admin.professeurs.index') }}"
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
}

.btn{
    min-width:140px;
}

</style>

@endsection