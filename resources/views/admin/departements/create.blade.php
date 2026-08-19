@extends('layouts.admin')

@section('titre', 'Ajouter un département')

@section('contenu')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-building text-primary"></i>
                    Ajouter un département
                </h2>

                <p class="text-muted mb-0">
                    Créez un nouveau département pour votre établissement.
                </p>
            </div>

            <a href="{{ route('admin.departements.index') }}"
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
                    <h6 class="fw-bold">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        Veuillez corriger les erreurs suivantes :
                    </h6>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $erreur)
                            <li>{{ $erreur }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.departements.store') }}">
                @csrf

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        <i class="fa-solid fa-building-columns text-primary"></i>
                        Nom du département
                    </label>

                    <input
                        type="text"
                        name="nom"
                        class="form-control"
                        value="{{ old('nom') }}"
                        placeholder="Ex : Informatique"
                        required>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.departements.index') }}"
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

.form-control{
    height:50px;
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

.alert{
    border-radius:12px;
}

</style>

@endsection