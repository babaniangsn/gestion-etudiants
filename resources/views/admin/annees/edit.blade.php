@extends('layouts.admin')

@section('titre', 'Modifier une année scolaire')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-pen-to-square text-warning"></i>
                    Modifier une année scolaire
                </h2>
                <p class="text-muted mb-0">
                    Modifiez les informations de l'année scolaire.
                </p>
            </div>

            <a href="{{ route('admin.annees.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

    <!-- Formulaire -->
    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('admin.annees.update', $annee) }}">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <!-- Libellé -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calendar-days text-primary"></i>
                            Libellé
                        </label>

                        <input
                            type="text"
                            name="libelle"
                            class="form-control"
                            value="{{ $annee->libelle }}"
                            placeholder="Ex : 2025 - 2026"
                            required>
                    </div>

                    <!-- Date début -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calendar-plus text-success"></i>
                            Date de début
                        </label>

                        <input
                            type="date"
                            name="date_debut"
                            class="form-control"
                            value="{{ $annee->date_debut }}"
                            required>
                    </div>

                    <!-- Date fin -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calendar-minus text-danger"></i>
                            Date de fin
                        </label>

                        <input
                            type="date"
                            name="date_fin"
                            class="form-control"
                            value="{{ $annee->date_fin }}"
                            required>
                    </div>

                    <!-- Année active -->
                    <div class="col-md-12">
                        <div class="form-check form-switch mt-2">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="active"
                                value="1"
                                id="active"
                                {{ $annee->active ? 'checked' : '' }}>

                            <label class="form-check-label fw-semibold" for="active">
                                Définir comme année scolaire active
                            </label>
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.annees.index') }}"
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

.form-control{
    height:48px;
    border-radius:10px;
}

.form-control:focus{
    border-color:#0d6efd;
    box-shadow:0 0 0 .15rem rgba(13,110,253,.15);
}

label{
    margin-bottom:8px;
}

.btn{
    min-width:140px;
}

.form-switch .form-check-input{
    width:55px;
    height:28px;
}
</style>

@endsection
