@extends('layouts.admin')

@section('titre', 'Modifier un étudiant')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-user-pen text-warning me-2"></i>
                    Modifier un étudiant
                </h2>

                <p class="text-muted mb-0">
                    Mise à jour des informations de
                    <strong>{{ $etudiant->prenom }} {{ $etudiant->nom }}</strong>.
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

            @if ($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('admin.etudiants.update', $etudiant) }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    <!-- Nom -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-user text-primary me-1"></i>
                            Nom
                        </label>

                        <input
                            type="text"
                            name="nom"
                            class="form-control"
                            value="{{ old('nom', $etudiant->nom) }}"
                            required>

                    </div>

                    <!-- Prénom -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-user text-primary me-1"></i>
                            Prénom
                        </label>

                        <input
                            type="text"
                            name="prenom"
                            class="form-control"
                            value="{{ old('prenom', $etudiant->prenom) }}"
                            required>

                    </div>

                    <!-- Matricule -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-id-card text-success me-1"></i>
                            Matricule
                        </label>

                        <input
                            type="text"
                            name="matricule"
                            class="form-control"
                            value="{{ old('matricule', $etudiant->matricule) }}"
                            required>

                    </div>

                    <!-- Classe -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-users text-primary me-1"></i>
                            Classe
                        </label>

                        <select name="niveau_id" class="form-select">

                            <option value="">-- Choisir une classe --</option>

                            @foreach ($niveaux as $niveau)

                                <option value="{{ $niveau->id }}"
                                    @selected(old('niveau_id', $etudiant->niveau_id) == $niveau->id)>

                                    {{ $niveau->nom }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Date naissance -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calendar-days text-success me-1"></i>
                            Date de naissance
                        </label>

                        <input
                            type="date"
                            name="date_naissance"
                            class="form-control"
                            value="{{ old('date_naissance', $etudiant->date_naissance) }}">

                    </div>

                    <!-- Téléphone -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-phone text-info me-1"></i>
                            Téléphone
                        </label>

                        <input
                            type="text"
                            name="telephone"
                            class="form-control"
                            value="{{ old('telephone', $etudiant->telephone) }}">

                    </div>

                    <!-- Adresse -->
                    <div class="col-md-12">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i>
                            Adresse
                        </label>

                        <input
                            type="text"
                            name="adresse"
                            class="form-control"
                            value="{{ old('adresse', $etudiant->adresse) }}">

                    </div>

                    <!-- Photo actuelle -->
                    @if($etudiant->photo)

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Photo actuelle
                        </label>

                        <div class="text-center">

                            <img src="{{ asset('storage/'.$etudiant->photo) }}"
                                 class="img-thumbnail rounded-circle shadow"
                                 style="width:160px;height:160px;object-fit:cover;">

                        </div>

                    </div>

                    @endif

                    <!-- Nouvelle photo -->
                    <div class="{{ $etudiant->photo ? 'col-md-8' : 'col-md-12' }}">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-camera text-warning me-1"></i>
                            Nouvelle photo (optionnelle)
                        </label>

                        <input
                            type="file"
                            name="photo"
                            class="form-control">

                        <small class="text-muted">
                            Laissez vide si vous souhaitez conserver la photo actuelle.
                        </small>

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
                            class="btn btn-warning text-white rounded-pill px-4">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Mettre à jour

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

.img-thumbnail{
    border:4px solid #fff;
}

.btn{
    min-width:150px;
}

label{
    margin-bottom:8px;
    font-weight:600;
}

</style>

@endsection