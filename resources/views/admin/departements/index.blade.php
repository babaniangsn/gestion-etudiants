@extends('layouts.admin')

@section('titre', 'Départements')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-building text-primary"></i>
                    Gestion des départements
                </h2>
                <p class="text-muted mb-0">
                    Liste de tous les départements enregistrés.
                </p>
            </div>

            <a href="{{ route('admin.departements.create') }}" class="btn btn-primary rounded-pill px-4">
                <i class="fa-solid fa-plus"></i>
                Ajouter un département
            </a>

        </div>
    </div>

    <!-- Message d'erreur -->
    @if(session('error'))
        <div class="alert alert-danger shadow-sm rounded-3">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Barre de recherche -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">

            <div class="row align-items-center g-3">

                <div class="col-lg-8">

                    <div class="input-group">

                        <span class="input-group-text bg-primary text-white border-0">
                            <i class="fa-solid fa-search"></i>
                        </span>

                        <input
                            type="text"
                            id="searchInput"
                            class="form-control border-0"
                            placeholder="Rechercher un département..."
                            autocomplete="off">

                    </div>

                </div>

                <div class="col-lg-4 text-lg-end">

                    <span class="badge bg-primary fs-6 px-3 py-2">
                        <i class="fa-solid fa-building"></i>
                        Total : {{ count($departements) }}
                    </span>

                </div>

            </div>

        </div>
    </div>

    <!-- Tableau -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="tableDepartements">

                    <thead class="table-primary">

                        <tr>
                            <th>Département</th>
                            <th>Nombre de professeurs</th>
                            <th class="text-center" width="170">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($departements as $departement)

                        <tr>

                            <td class="fw-semibold">
                                <i class="fa-solid fa-building text-primary me-2"></i>
                                {{ $departement->nom }}
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    {{ $departement->professeurs_count }} professeur(s)
                                </span>
                            </td>

                            <td class="text-center">

                                <div class="btn-group">

                                    <a href="{{ route('admin.departements.edit', $departement) }}"
                                       class="btn btn-warning btn-sm"
                                       title="Modifier">

                                        <i class="fa-solid fa-pen"></i>

                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.departements.destroy', $departement) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Supprimer ce département ?');">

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

                            <td colspan="3" class="text-center py-5 text-muted">

                                <i class="fa-solid fa-folder-open fa-3x mb-3"></i>

                                <br>

                                Aucun département enregistré.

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
.input-group{
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 .125rem .25rem rgba(0,0,0,.075);
}

.input-group-text{
    width:55px;
    justify-content:center;
    font-size:17px;
}

#searchInput{
    height:48px;
    font-size:15px;
    box-shadow:none!important;
}

#searchInput:focus{
    box-shadow:0 0 0 .15rem rgba(13,110,253,.15)!important;
}

.table td,
.table th{
    vertical-align:middle;
}

.btn-group .btn{
    margin:0 2px;
}

.badge{
    font-size:.85rem;
}
</style>

<script>
document.getElementById("searchInput").addEventListener("keyup", function () {

    let filtre = this.value.toLowerCase();

    document.querySelectorAll("#tableDepartements tbody tr").forEach(function(ligne){

        ligne.style.display = ligne.innerText.toLowerCase().includes(filtre)
            ? ""
            : "none";

    });

});
</script>

@endsection