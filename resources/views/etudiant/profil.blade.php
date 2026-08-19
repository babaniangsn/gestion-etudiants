@extends('layouts.etudiant')

@section('titre', 'Mon profil')

@section('contenu')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-user text-primary"></i>
                    Mon profil
                </h2>

                <p class="text-muted mb-0">
                    Consultez vos informations personnelles et modifiez votre mot de passe.
                </p>

            </div>

        </div>

    </div>

    <div class="row g-4">

        <!-- Informations -->
        <div class="col-lg-7">

            <div class="card border-0 shadow rounded-4">

                <div class="card-header bg-primary text-white rounded-top-4">

                    <h5 class="mb-0">
                        <i class="fa-solid fa-id-card"></i>
                        Informations personnelles
                    </h5>

                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="text-muted">Nom complet</label>
                            <h6 class="fw-bold">
                                {{ $etudiant->prenom }} {{ $etudiant->nom }}
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted">Matricule</label>
                            <h6 class="fw-bold">
                                {{ $etudiant->matricule }}
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted">Email</label>
                            <h6 class="fw-bold">
                                {{ $etudiant->user->email }}
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted">Téléphone</label>
                            <h6 class="fw-bold">
                                {{ $etudiant->telephone ?? '—' }}
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted">Classe</label>
                            <h6 class="fw-bold">
                                {{ $etudiant->niveau->nom ?? '—' }}
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted">Adresse</label>
                            <h6 class="fw-bold">
                                {{ $etudiant->adresse ?? '—' }}
                            </h6>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Mot de passe -->
        <div class="col-lg-5">

            <div class="card border-0 shadow rounded-4">

                <div class="card-header bg-success text-white rounded-top-4">

                    <h5 class="mb-0">
                        <i class="fa-solid fa-lock"></i>
                        Modifier le mot de passe
                    </h5>

                </div>

                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $erreur)
                                    <li>{{ $erreur }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('etudiant.profil.mot-de-passe') }}">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Mot de passe actuel
                            </label>

                            <input
                                type="password"
                                name="mot_de_passe_actuel"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Nouveau mot de passe
                            </label>

                            <input
                                type="password"
                                name="nouveau_mot_de_passe"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Confirmer le mot de passe
                            </label>

                            <input
                                type="password"
                                name="nouveau_mot_de_passe_confirmation"
                                class="form-control"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success rounded-pill w-100">

                            <i class="fa-solid fa-floppy-disk"></i>
                            Mettre à jour le mot de passe

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<style>

.card{
    border-radius:18px;
}

.card-header{
    border:none;
}

label{
    font-size:14px;
    color:#6c757d;
}

h6{
    margin-top:5px;
    font-size:17px;
    font-weight:600;
}

.form-control{
    height:48px;
    border-radius:10px;
}

.form-control:focus{
    border-color:#0d6efd;
    box-shadow:0 0 0 .15rem rgba(13,110,253,.15);
}

.btn{
    min-height:48px;
}

</style>

@endsection