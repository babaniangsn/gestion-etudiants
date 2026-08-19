@extends('layouts.admin')

@section('titre', 'Étudiants')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">



    <div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-chalkboard-user text-primary"></i>
                    Gestion des etudiants
                </h2>
                <p class="text-muted mb-0">
                    Liste de tous les étudiants enregistrés.
                </p>
            </div>

            <a href="{{ route('admin.etudiants.create') }}" class="btn btn-primary rounded-pill px-4">
                <i class="fa-solid fa-plus"></i>
                Ajouter un étudiant
            </a>
        </div>
    </div>


    <!-- Barre de recherche -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-lg-6 mb-3 mb-lg-0">

                    <div class="input-group">

                        <span class="input-group-text bg-primary text-white">
                            <i class="fa-solid fa-search"></i>
                        </span>

                        <input
                            type="text"
                            id="searchInput"
                            class="form-control"
                            placeholder=" Rechercher un étudiant...">

                    </div>

                </div>

                <div class="col-lg-6 text-lg-end">

                    <span class="badge bg-primary fs-6 p-2">
                        Total : {{ $etudiants->total() }} étudiant(s)
                    </span>

                </div>

            </div>

        </div>
    </div>

    <!-- Tableau -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="tableEtudiants">

                    <thead class="table-primary">

                        <tr>
                            <th>Matricule</th>
                            <th>Nom complet</th>
                            <th>Classe</th>
                            <th>Téléphone</th>
                            <th class="text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($etudiants as $etudiant)

                        <tr>

                            <td class="fw-semibold">
                                {{ $etudiant->matricule }}
                            </td>

                            <td>
                                <strong>
                                    {{ $etudiant->prenom }} {{ $etudiant->nom }}
                                </strong>
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $etudiant->niveau->nom }}
                                </span>
                            </td>

                            <td>
                                {{ $etudiant->telephone }}
                            </td>

                            <td class="text-center">

                                <div class="btn-group">

                                    <a href="{{ route('admin.etudiants.show',$etudiant) }}"
                                        class="btn btn-info btn-sm"
                                        title="Voir">

                                        <i class="fa-solid fa-eye"></i>

                                    </a>

                                    <a href="{{ route('admin.etudiants.edit',$etudiant) }}"
                                        class="btn btn-warning btn-sm"
                                        title="Modifier">

                                        <i class="fa-solid fa-pen"></i>

                                    </a>

                                    <a href="{{ route('admin.etudiants.bulletin',$etudiant) }}"
                                        class="btn btn-secondary btn-sm"
                                        title="Bulletin">

                                        <i class="fa-solid fa-file-pdf"></i>

                                    </a>

                                    <form action="{{ route('admin.etudiants.destroy',$etudiant) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Supprimer cet étudiant ?')">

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

                            <td colspan="5" class="text-center py-5 text-muted">

                                <i class="fa-solid fa-users-slash fa-3x mb-3"></i>

                                <br>

                                Aucun étudiant trouvé.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $etudiants->links() }}
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const input = document.getElementById("searchInput");
    const lignes = document.querySelectorAll("#tableEtudiants tbody tr");

    input.addEventListener("keyup", function () {

        let valeur = this.value.toLowerCase();

        lignes.forEach(function(ligne) {

            if (ligne.innerText.toLowerCase().indexOf(valeur) > -1) {
                ligne.style.display = "";
            } else {
                ligne.style.display = "none";
            }

        });

    });

});
</script>

@endsection