@extends('layouts.etudiant')

@section('titre', 'Tableau de bord')

@section('contenu')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-user-graduate text-primary"></i>
                    Bonjour {{ $etudiant->prenom }} {{ $etudiant->nom }}
                </h2>

                <p class="text-muted mb-0">
                    Bienvenue sur votre espace étudiant.
                </p>

            </div>

        </div>

    </div>

    <!-- Statistiques -->
    <div class="row g-4 mb-4">

        <div class="col-md-4">

            <div class="card border-0 shadow rounded-4 bg-danger text-white">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small>Nombre d'absences</small>

                            <h2 class="fw-bold mt-2">{{ $absences }}</h2>

                        </div>

                        <i class="fa-solid fa-user-xmark fa-3x opacity-75"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

   <!-- Dernières notes -->
<div class="card border-0 shadow rounded-4 mb-4">

    <div class="card-header bg-success text-white rounded-top-4">
        <h5 class="mb-0">
            <i class="fa-solid fa-chart-line"></i>
            Mes dernières notes
        </h5>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Cours</th>
                        <th>Devoir</th>
                        <th>Examen</th>
                        <th>Moyenne</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($notes as $note)

                        <tr>

                            <td>
                                <i class="fa-solid fa-book text-primary me-2"></i>
                                {{ $note->cours->nom }}
                            </td>

                            <td>
                                <span class="badge bg-warning text-dark fs-6">
                                    {{ $note->note_controle }}/20
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-info fs-6">
                                    {{ $note->note_examen }}/20
                                </span>
                            </td>

                            <td>
                                @if($note->moyenne >= 10)
                                    <span class="badge bg-success fs-6">
                                        {{ $note->moyenne }}/20
                                    </span>
                                @else
                                    <span class="badge bg-danger fs-6">
                                        {{ $note->moyenne }}/20
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-folder-open fa-3x mb-3"></i><br>
                                Aucune note disponible.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

    <!-- Emploi du temps -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-header bg-primary text-white rounded-top-4">

            <h5 class="mb-0">
                <i class="fa-solid fa-calendar-days"></i>
                Mon emploi du temps
            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>Jour</th>
                            <th>Heure</th>
                            <th>Cours</th>
                            <th>Salle</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($emploiDuTemps as $creneau)

                            <tr>

                                <td>{{ $creneau->jour }}</td>

                                <td>
                                    {{ $creneau->heure_debut }}
                                    —
                                    {{ $creneau->heure_fin }}
                                </td>

                                <td>

                                    <i class="fa-solid fa-book text-primary me-2"></i>

                                    {{ $creneau->cours->nom ?? '—' }}

                                </td>

                                <td>

                                    <span class="badge bg-info">

                                        {{ $creneau->salle ?? '—' }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center py-5 text-muted">

                                    <i class="fa-solid fa-calendar-xmark fa-3x mb-3"></i>

                                    <br>

                                    Aucun créneau pour le moment.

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

.table th{
    background:#f8f9fa;
}

.badge{
    font-size:14px;
}

</style>

@endsection