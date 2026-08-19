
@extends('layouts.admin')

@section('titre', 'Fiche professeur')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-user-tie text-primary"></i>
                    {{ $professeur->prenom }} {{ $professeur->nom }}
                </h2>

                <p class="text-muted mb-0">
                    Informations détaillées du professeur.
                </p>
            </div>

            <a href="{{ route('admin.professeurs.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-left"></i>
                Retour
            </a>

        </div>
    </div>

    <!-- Informations générales -->
    <div class="card border-0 shadow rounded-4 mb-4">

        <div class="card-header bg-primary text-white rounded-top-4">
            <h5 class="mb-0">
                <i class="fa-solid fa-circle-info"></i>
                Informations générales
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted">
                        <i class="fa-solid fa-user text-primary me-1"></i>
                        Nom complet
                    </label>
                    <h6 class="fw-bold">
                        {{ $professeur->prenom }} {{ $professeur->nom }}
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">
                        <i class="fa-solid fa-graduation-cap text-success me-1"></i>
                        Spécialité
                    </label>
                    <h6 class="fw-bold">
                        {{ $professeur->specialite ?? 'Non renseignée' }}
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">
                        <i class="fa-solid fa-building text-warning me-1"></i>
                        Département
                    </label>
                    <h6 class="fw-bold">
                        {{ $professeur->departement->nom ?? '—' }}
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">
                        <i class="fa-solid fa-phone text-danger me-1"></i>
                        Téléphone
                    </label>
                    <h6 class="fw-bold">
                        {{ $professeur->telephone ?? '—' }}
                    </h6>
                </div>

            </div>

        </div>

    </div>

    <!-- Cours enseignés -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-header bg-success text-white rounded-top-4">
            <h5 class="mb-0">
                <i class="fa-solid fa-book-open"></i>
                Cours enseignés
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th>Nom du cours</th>
                            <th>Classe</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($professeur->cours as $cours)

                            <tr>

                                <td>
                                    <i class="fa-solid fa-book text-primary me-2"></i>
                                    {{ $cours->nom }}
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $cours->niveau->nom ?? '—' }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="2" class="text-center py-5 text-muted">

                                    <i class="fa-solid fa-folder-open fa-3x mb-3"></i>

                                    <br>

                                    Aucun cours assigné.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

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
    font-weight:600;
}

h6{
    margin-top:5px;
    font-size:17px;
}

.table th{
    background:#f8f9fa;
    font-weight:600;
}

.table td{
    vertical-align:middle;
}

.btn{
    min-width:140px;
}

.badge{
    font-size:13px;
    padding:8px 14px;
    border-radius:20px;
}

</style>

@endsection