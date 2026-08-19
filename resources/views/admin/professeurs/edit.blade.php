@extends('layouts.admin')

@section('titre', 'Modifier un professeur')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-user-pen text-primary"></i>
                    Modifier un professeur
                </h2>

                <p class="text-muted mb-0">
                    Modifiez les informations de
                    <strong>{{ $professeur->prenom }} {{ $professeur->nom }}</strong>.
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

            <form method="POST"
                  action="{{ route('admin.professeurs.update', $professeur) }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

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

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-user text-primary"></i>
                            Nom
                        </label>

                        <input type="text"
                               name="nom"
                               class="form-control"
                               value="{{ old('nom',$professeur->nom) }}"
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
                               value="{{ old('prenom',$professeur->prenom) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-graduation-cap text-success"></i>
                            Spécialité
                        </label>

                        <input type="text"
                               name="specialite"
                               class="form-control"
                               value="{{ old('specialite',$professeur->specialite) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-building text-warning"></i>
                            Département
                        </label>

                        <select name="departement_id" class="form-select">

                            <option value="">-- Choisir un département --</option>

                            @foreach($departements as $departement)

                                <option value="{{ $departement->id }}"
                                    @selected($professeur->departement_id == $departement->id)>

                                    {{ $departement->nom }}

                                </option>

                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-phone text-danger"></i>
                            Téléphone
                        </label>

                        <input type="text"
                               name="telephone"
                               class="form-control"
                               value="{{ old('telephone',$professeur->telephone) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-image text-info"></i>
                            Nouvelle photo
                        </label>

                        <input type="file"
                               name="photo"
                               class="form-control">

                        <small class="text-muted">
                            Laissez vide pour conserver la photo actuelle.
                        </small>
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

.card-header{
    border:none;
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