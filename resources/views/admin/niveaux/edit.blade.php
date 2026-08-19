
@extends('layouts.admin')

@section('titre', 'Modifier une classe')

@section('contenu')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-school text-primary"></i>
                    Modifier la classe
                </h2>

                <p class="text-muted mb-0">
                    Modifiez les informations de la classe <strong>{{ $niveau->nom }}</strong>.
                </p>
            </div>

            <a href="{{ route('admin.niveaux.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-left"></i>
                Retour
            </a>

        </div>
    </div>

    <!-- Formulaire -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            <form method="POST" action="{{ route('admin.niveaux.update', $niveau) }}">

                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <strong>Veuillez corriger les erreurs :</strong>
                        <ul class="mb-0 mt-2">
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
                            <i class="fa-solid fa-graduation-cap text-primary"></i>
                            Nom de la classe
                        </label>

                        <input
                            type="text"
                            name="nom"
                            class="form-control"
                            value="{{ old('nom', $niveau->nom) }}"
                            placeholder="Ex : Licence 1 Informatique"
                            required>
                    </div>

                    <!-- Cycle -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-layer-group text-success"></i>
                            Cycle
                        </label>

                        <input
                            type="text"
                            name="cycle"
                            class="form-control"
                            value="{{ old('cycle', $niveau->cycle) }}"
                            placeholder="Ex : Licence, Master, BTS...">
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.niveaux.index') }}"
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

</style>

@endsection