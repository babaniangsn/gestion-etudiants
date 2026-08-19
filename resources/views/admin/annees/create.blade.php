@extends('layouts.admin')

@section('titre', 'Ajouter une année scolaire')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-calendar-plus text-primary me-2"></i>
                    Ajouter une année scolaire
                </h2>

                <p class="text-muted mb-0">
                    Renseignez les informations de la nouvelle année scolaire.
                </p>
            </div>

            <a href="{{ route('admin.annees.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">

                <i class="fa-solid fa-arrow-left me-2"></i>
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

            <form method="POST" action="{{ route('admin.annees.store') }}">

                @csrf

                <div class="row g-4">

                    <!-- Libellé -->
                    <div class="col-md-12">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-tag text-primary me-1"></i>
                            Libellé
                        </label>

                        <input
                            type="text"
                            name="libelle"
                            class="form-control"
                            placeholder="Ex : 2025 - 2026"
                            value="{{ old('libelle') }}"
                            required>

                    </div>

                    <!-- Date début -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calendar-day text-success me-1"></i>
                            Date de début
                        </label>

                        <input
                            type="date"
                            name="date_debut"
                            class="form-control"
                            value="{{ old('date_debut') }}"
                            required>

                    </div>

                    <!-- Date fin -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calendar-check text-danger me-1"></i>
                            Date de fin
                        </label>

                        <input
                            type="date"
                            name="date_fin"
                            class="form-control"
                            value="{{ old('date_fin') }}"
                            required>

                    </div>

                    <!-- Active -->
                    <div class="col-md-12">

                        <div class="form-check form-switch mt-2">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="active"
                                name="active"
                                value="1"
                                {{ old('active') ? 'checked' : '' }}>

                            <label class="form-check-label fw-semibold" for="active">
                                Définir comme année scolaire active
                            </label>

                        </div>

                        <small class="text-muted">
                            Une seule année scolaire peut être active à la fois.
                        </small>

                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.annees.index') }}"
                       class="btn btn-outline-secondary rounded-pill px-4">

                        <i class="fa-solid fa-xmark me-2"></i>
                        Annuler

                    </a>

                    <button
                        type="submit"
                        class="btn btn-success rounded-pill px-4">

                        <i class="fa-solid fa-floppy-disk me-2"></i>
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

.form-control{
    height:48px;
    border-radius:10px;
}

.form-control:focus{
    border-color:#0d6efd;
    box-shadow:0 0 0 .15rem rgba(13,110,253,.15);
}

.form-switch .form-check-input{
    width:3rem;
    height:1.5rem;
}

.btn{
    min-width:150px;
}

label{
    margin-bottom:8px;
}

</style>

@endsection