@extends('layouts.professeur')

@section('titre', 'Tableau de bord')

@section('contenu')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="fa-solid fa-chalkboard-teacher text-primary"></i>
                Bonjour {{ $professeur->prenom }} {{ $professeur->nom }}
            </h2>
            <p class="text-muted mb-0">
                Bienvenue sur votre espace professeur.
            </p>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Mes cours</h6>
                            <h2>{{ $cours->count() }}</h2>
                        </div>
                        <i class="fa-solid fa-book fa-3x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Liste des cours -->
    <div class="card border-0 shadow">

        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="fa-solid fa-book-open"></i>
                Mes cours
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Cours</th>
                            <th>Classe</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($cours as $cour)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <i class="fa-solid fa-book text-primary me-2"></i>
                                    {{ $cour->nom }}
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $cour->niveau->nom ?? '—' }}
                                    </span>
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('professeur.notes.saisie', $cour) }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="fa-solid fa-pen"></i>
                                        Notes
                                    </a>

                                    <a href="{{ route('professeur.presences.appel', $cour) }}"
                                       class="btn btn-success btn-sm">
                                        <i class="fa-solid fa-user-check"></i>
                                        Appel
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open fa-3x mb-3"></i><br>
                                    Aucun cours disponible.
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
    border-radius:15px;
}

.card-header{
    border:none;
    font-weight:bold;
}

.table th{
    background:#f8f9fa;
}

.table td{
    vertical-align:middle;
}

.btn{
    border-radius:8px;
}

.badge{
    font-size:13px;
    padding:7px 10px;
}

</style>

@endsection