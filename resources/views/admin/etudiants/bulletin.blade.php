@extends('layouts.admin')

@section('titre', 'Bulletin')

@section('contenu')

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-file-lines text-primary me-2"></i>
                    Bulletin de notes
                </h2>

                <p class="text-muted mb-0">
                    Année scolaire :
                    <strong>{{ $anneeActive->libelle ?? 'Non définie' }}</strong>
                </p>
            </div>

            <div class="text-end">
                <button onclick="window.print()" class="btn btn-success rounded-pill px-4">
                    <i class="fa-solid fa-print"></i>
                    Imprimer
                </button>

                <a href="{{ route('admin.etudiants.index') }}"
                   class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fa-solid fa-arrow-left"></i>
                    Retour
                </a>
            </div>

        </div>
    </div>

    <!-- Informations étudiant -->
    <div class="card border-0 shadow rounded-4 mb-4">

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <h5 class="fw-bold text-primary mb-3">
                        <i class="fa-solid fa-user-graduate"></i>
                        Informations de l'étudiant
                    </h5>

                    <p><strong>Nom :</strong> {{ $etudiant->nom }}</p>

                    <p><strong>Prénom :</strong> {{ $etudiant->prenom }}</p>

                    <p><strong>Matricule :</strong> {{ $etudiant->matricule }}</p>

                    <p><strong>Classe :</strong> {{ $etudiant->niveau->nom ?? '—' }}</p>

                </div>

                <div class="col-md-6 text-center">

                    @if($etudiant->photo)

                        <img src="{{ asset('storage/'.$etudiant->photo) }}"
                             class="rounded-circle shadow border"
                             width="140"
                             height="140"
                             style="object-fit:cover;">

                    @else

                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center shadow"
                             style="width:140px;height:140px;">

                            <i class="fa-solid fa-user-graduate fa-4x text-secondary"></i>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

    <!-- Tableau -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-primary">

                        <tr>

                            <th>Cours</th>

                            <th class="text-center">Contrôle</th>

                            <th class="text-center">Examen</th>

                            <th class="text-center">Moyenne</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($notes as $note)

                            <tr>

                                <td class="fw-semibold">
                                    {{ $note->cours->nom }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-info">
                                        {{ $note->note_controle }}/20
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-warning text-dark">
                                        {{ $note->note_examen }}/20
                                    </span>
                                </td>

                                <td class="text-center">

                                    @if($note->moyenne >= 10)

                                        <span class="badge bg-success fs-6">
                                            {{ number_format($note->moyenne,2) }}/20
                                        </span>

                                    @else

                                        <span class="badge bg-danger fs-6">
                                            {{ number_format($note->moyenne,2) }}/20
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center py-5">

                                    <i class="fa-solid fa-folder-open fa-3x text-secondary mb-3"></i>

                                    <br>

                                    Aucune note disponible.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Moyenne générale -->
    <div class="card border-0 shadow-sm rounded-4 mt-4">

        <div class="card-body text-center">

            <h3 class="fw-bold">

                Moyenne générale

                @if($moyenneGenerale >= 10)

                    <span class="badge bg-success fs-4">
                        {{ number_format($moyenneGenerale,2) }}/20
                    </span>

                @else

                    <span class="badge bg-danger fs-4">
                        {{ number_format($moyenneGenerale,2) }}/20
                    </span>

                @endif

            </h3>

        </div>

    </div>

</div>

<style>

.card{
    border-radius:18px;
}

.table th{
    white-space:nowrap;
}

.badge{
    padding:8px 12px;
}

@media print{

    .btn,
    .navbar-admin,
    .liens{
        display:none !important;
    }

    body{
        background:#fff;
    }

    .card{
        border:none !important;
        box-shadow:none !important;
    }

}

</style>

@endsection