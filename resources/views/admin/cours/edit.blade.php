@extends('layouts.admin')

@section('titre', 'Modifier un cours')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-book-open text-primary"></i>
                    Modifier un cours
                </h2>

                <p class="text-muted mb-0">
                    Modifiez les informations du cours
                    <strong>{{ $cours->nom }}</strong>.
                </p>
            </div>

            <a href="{{ route('admin.cours.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-left"></i>
                Retour
            </a>

        </div>
    </div>

    <!-- Formulaire -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            <form method="POST" action="{{ route('admin.cours.update', $cours) }}">

                @csrf
                @method('PUT')

                @if($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $erreur)
                                <li>{{ $erreur }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row g-4">

                    <!-- Nom du cours -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-book text-primary"></i>
                            Nom du cours
                        </label>

                        <input
                            type="text"
                            name="nom"
                            class="form-control"
                            value="{{ old('nom', $cours->nom) }}"
                            required>
                    </div>

                    <!-- Coefficient -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calculator text-success"></i>
                            Coefficient
                        </label>

                        <input
                            type="number"
                            name="coefficient"
                            class="form-control"
                            value="{{ old('coefficient', $cours->coefficient) }}"
                            min="1"
                            max="10"
                            required>
                    </div>

                    <!-- Professeur -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-chalkboard-user text-warning"></i>
                            Professeur
                        </label>

                        <select name="teacher_id" class="form-select">

                            <option value="">-- Choisir un professeur --</option>

                            @foreach($professeurs as $professeur)

                                <option value="{{ $professeur->id }}"
                                    @selected(old('teacher_id', $cours->teacher_id) == $professeur->id)>

                                    {{ $professeur->prenom }} {{ $professeur->nom }}

                                </option>

                            @endforeach

                        </select>
                    </div>

                    <!-- Classe -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-users text-info"></i>
                            Classe
                        </label>

                        <select
                            name="niveau_id"
                            class="form-select"
                            required>

                            @foreach($niveaux as $niveau)

                                <option value="{{ $niveau->id }}"
                                    @selected(old('niveau_id', $cours->niveau_id) == $niveau->id)>

                                    {{ $niveau->nom }}

                                </option>

                            @endforeach

                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.cours.index') }}"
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