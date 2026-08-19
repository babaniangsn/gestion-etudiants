@extends('layouts.admin')

@section('titre', 'Présences')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>

                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-circle-check text-primary"></i>
                    Gestion des présences
                </h2>

                <p class="text-muted mb-0">
                    Sélectionnez un cours pour effectuer l'appel des étudiants.
                </p>

            </div>

        </div>

    </div>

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
                            placeholder="Rechercher un cours ou une classe..."
                            autocomplete="off">

                    </div>

                </div>

                <div class="col-lg-4 text-lg-end">

                    <span class="badge bg-primary fs-6 px-3 py-2">
                        <i class="fa-solid fa-book"></i>
                        Total : {{ count($cours) }}
                    </span>

                </div>

            </div>

        </div>

    </div>

    <!-- Tableau -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="tablePresences">

                    <thead class="table-primary">

                        <tr>
                            <th>Cours</th>
                            <th>Classe</th>
                            <th class="text-center">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($cours as $cour)

                            <tr>

                                <td class="fw-semibold">
                                    <i class="fa-solid fa-book text-primary me-2"></i>
                                    {{ $cour->nom }}
                                </td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $cour->niveau->nom ?? '—' }}
                                    </span>
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('admin.presences.appel', $cour) }}"
                                       class="btn btn-success btn-sm rounded-pill px-3">

                                        <i class="fa-solid fa-user-check me-1"></i>
                                        Faire l'appel

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center py-5 text-muted">

                                    <i class="fa-solid fa-folder-open fa-3x mb-3"></i>

                                    <br>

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

.badge{
    font-size:.85rem;
}
</style>

<script>
document.getElementById("searchInput").addEventListener("keyup", function () {

    let filtre = this.value.toLowerCase();

    document.querySelectorAll("#tablePresences tbody tr").forEach(function(ligne){

        ligne.style.display = ligne.innerText.toLowerCase().includes(filtre)
            ? ""
            : "none";

    });

});
</script>

@endsection