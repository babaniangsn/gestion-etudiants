@extends('layouts.admin')

@section('titre', 'Années scolaires')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-calendar-days text-primary me-2"></i>
                    Gestion des années scolaires
                </h2>

                <p class="text-muted mb-0">
                    Gérez les différentes années scolaires de votre établissement.
                </p>
            </div>

            <a href="{{ route('admin.annees.create') }}" class="btn btn-primary rounded-pill px-4">
                <i class="fa-solid fa-plus me-2"></i>
                Ajouter une année
            </a>

        </div>
    </div>

    <!-- Barre de recherche -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <div class="input-group">

                        <span class="input-group-text bg-primary text-white border-0">
                            <i class="fa-solid fa-search"></i>
                        </span>

                        <input
                            type="text"
                            id="searchInput"
                            class="form-control"
                            placeholder="Rechercher une année scolaire...">

                    </div>

                </div>

                <div class="col-lg-6 text-lg-end mt-3 mt-lg-0">

                    <span class="badge bg-primary fs-6">
                        Total : {{ $annees->count() }}
                    </span>

                </div>

            </div>

        </div>
    </div>

    <!-- Tableau -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="tableAnnees">

                    <thead class="table-primary">

                        <tr>
                            <th>Libellé</th>
                            <th>Date de début</th>
                            <th>Date de fin</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($annees as $annee)

                            <tr>

                                <td class="fw-semibold">
                                    <i class="fa-solid fa-calendar text-primary me-2"></i>
                                    {{ $annee->libelle }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($annee->date_debut)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($annee->date_fin)->format('d/m/Y') }}
                                </td>

                                <td>
                                    @if($annee->active)
                                        <span class="badge bg-success">
                                            <i class="fa-solid fa-circle-check me-1"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fa-solid fa-circle-xmark me-1"></i>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">

                                    <div class="btn-group">

                                        <a href="{{ route('admin.annees.edit', $annee) }}"
                                           class="btn btn-warning btn-sm"
                                           title="Modifier">

                                            <i class="fa-solid fa-pen"></i>

                                        </a>

                                        <form action="{{ route('admin.annees.destroy', $annee) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Supprimer cette année scolaire ?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Supprimer">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center py-5">

                                    <i class="fa-solid fa-calendar-xmark fa-4x text-secondary mb-3"></i>

                                    <h5>Aucune année scolaire enregistrée</h5>

                                    <p class="text-muted">
                                        Cliquez sur <strong>Ajouter une année</strong> pour commencer.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

document.getElementById("searchInput").addEventListener("keyup", function () {

    let filtre = this.value.toLowerCase();

    let lignes = document.querySelectorAll("#tableAnnees tbody tr");

    lignes.forEach(function(ligne){

        ligne.style.display = ligne.innerText.toLowerCase().includes(filtre)
            ? ""
            : "none";

    });

});

</script>

@endsection