@extends('layouts.admin')

@section('titre', 'Professeurs')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-chalkboard-user text-primary"></i>
                    Gestion des professeurs
                </h2>
                <p class="text-muted mb-0">
                    Liste de tous les professeurs enregistrés.
                </p>
            </div>

            <a href="{{ route('admin.professeurs.create') }}" class="btn btn-primary rounded-pill px-4">
                <i class="fa-solid fa-plus"></i>
                Ajouter un professeur
            </a>
        </div>
    </div>

    <!-- Barre supérieure -->
    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body">

            <div class="row g-3 align-items-center">

                <div class="col-lg-6">
    <div class="input-group shadow-sm">

        <span class="input-group-text bg-primary text-white border-0">
            <i class="fa-solid fa-magnifying-glass"></i>
        </span>

        <input
            type="text"
            id="searchInput"
            class="form-control border-0"
            placeholder="Rechercher un professeur..."
            autocomplete="off">

    </div>
</div>

                <div class="col-lg-6 text-lg-end">
                    <span class="badge bg-primary fs-6">
                        Total : {{ $professeurs->total() }}
                    </span>
                </div>

            </div>

        </div>
    </div>

    <!-- Tableau -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="tableProfesseurs">

                    <thead class="table-primary">

                        <tr>
                            <th>Nom complet</th>
                            <th>Spécialité</th>
                            <th>Département</th>
                            <th>Téléphone</th>
                            <th class="text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($professeurs as $professeur)

                            <tr>

                                <td class="fw-semibold">
                                    <i class="fa-solid fa-user text-primary me-2"></i>
                                    {{ $professeur->prenom }} {{ $professeur->nom }}
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $professeur->specialite ?? 'Non renseignée' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $professeur->departement->nom ?? '—' }}
                                </td>

                                <td>
                                    {{ $professeur->telephone ?? '—' }}
                                </td>

                                <td class="text-center">

                                    <div class="btn-group">

                                        <a href="{{ route('admin.professeurs.show',$professeur) }}"
                                           class="btn btn-info btn-sm"
                                           title="Voir">

                                            <i class="fa-solid fa-eye"></i>

                                        </a>

                                        <a href="{{ route('admin.professeurs.edit',$professeur) }}"
                                           class="btn btn-warning btn-sm"
                                           title="Modifier">

                                            <i class="fa-solid fa-pen"></i>

                                        </a>

                                        <form action="{{ route('admin.professeurs.destroy',$professeur) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Supprimer ce professeur ?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger btn-sm">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center text-muted py-5">

                                    <i class="fa-solid fa-folder-open fa-3x mb-3"></i>

                                    <br>

                                    Aucun professeur enregistré.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $professeurs->links() }}
    </div>

</div>

<script>
document.getElementById("searchInput").addEventListener("keyup", function () {

    let filtre = this.value.toLowerCase();

    let lignes = document.querySelectorAll("#tableProfesseurs tbody tr");

    lignes.forEach(function(ligne){

        ligne.style.display = ligne.innerText.toLowerCase().includes(filtre)
            ? ""
            : "none";

    });

});
</script>

@endsection