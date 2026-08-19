@extends('layouts.admin')

@section('titre', 'Ajouter un créneau')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-calendar-plus text-primary"></i>
                    Ajouter un créneau
                </h2>

                <p class="text-muted mb-0">
                    Complétez les informations pour ajouter un nouveau créneau à l'emploi du temps.
                </p>

            </div>

            <a href="{{ route('admin.emploi-du-temps.index') }}"
               class="btn btn-outline-secondary rounded-pill">

                <i class="fa-solid fa-arrow-left"></i>
                Retour

            </a>

        </div>

    </div>

    <!-- Formulaire -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            <form method="POST" action="{{ route('admin.emploi-du-temps.store') }}">

                @csrf

                <div class="row g-4">

                    <!-- Cours -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-book text-primary"></i>
                            Cours
                        </label>

                        <select name="cours_id" class="form-select" required>

                            @foreach($cours as $cour)

                                <option value="{{ $cour->id }}">
                                    {{ $cour->nom }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Classe -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-users text-primary"></i>
                            Classe
                        </label>

                        <select name="niveau_id" class="form-select" required>

                            @foreach($niveaux as $niveau)

                                <option value="{{ $niveau->id }}">
                                    {{ $niveau->nom }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Jour -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calendar-day text-primary"></i>
                            Jour
                        </label>

                        <select name="jour" class="form-select" required>

                            <option>Lundi</option>
                            <option>Mardi</option>
                            <option>Mercredi</option>
                            <option>Jeudi</option>
                            <option>Vendredi</option>
                            <option>Samedi</option>

                        </select>

                    </div>

                    <!-- Heure début -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            <i class="fa-regular fa-clock text-success"></i>
                            Heure de début
                        </label>

                        <input
                            type="time"
                            name="heure_debut"
                            class="form-control"
                            required>

                    </div>

                    <!-- Heure fin -->
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            <i class="fa-regular fa-clock text-danger"></i>
                            Heure de fin
                        </label>

                        <input
                            type="time"
                            name="heure_fin"
                            class="form-control"
                            required>

                    </div>

                    <!-- Salle -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-door-open text-primary"></i>
                            Salle
                        </label>

                        <input
                            type="text"
                            name="salle"
                            class="form-control"
                            placeholder="Ex : Salle A12">

                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.emploi-du-temps.index') }}"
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