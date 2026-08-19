@extends('layouts.admin')

@section('titre', 'Classes')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-users text-primary"></i>
                    Gestion des classes
                </h2>
                <p class="text-muted mb-0">
                    Liste de toutes les classes enregistrées.
                </p>
            </div>

            <a href="{{ route('admin.niveaux.create') }}" class="btn btn-primary rounded-pill px-4">
                <i class="fa-solid fa-plus"></i>
                Ajouter une classe
            </a>

        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger shadow-sm rounded-3">
            <i class="fa-solid fa-circle-exclamation"></i>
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
                            placeholder="Rechercher une classe ou un cycle..."
                            autocomplete="off">

                    </div>

                </div>

                <div class="col-lg-4 text-lg-end">

                    <span class="badge bg-primary fs-6 px-3 py-2">
                        <i class="fa-solid fa-users"></i>
                        Total : {{ count($niveaux) }}
                    </span>

                </div>

            </div>

        </div>
    </div>

    <!-- Tableau -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="tableClasses">

                    <thead class="table-primary">

                        <tr>
                            <th>Nom</th>
                            <th>Cycle</th>
                            <th>Étudiants</th>
                            <th class="text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($niveaux as $niveau)

                        <tr>

                            <td class="fw-semibold">
                                <i class="fa-solid fa-users text-primary me-2"></i>
                                {{ $niveau->nom }}
                            </td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $niveau->cycle ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    {{ $niveau->etudiants_count }}
                                </span>
                            </td>

                            <td class="text-center">

                                <div class="btn-group">

                                    <a href="{{ route('admin.niveaux.edit', $niveau) }}"
                                        class="btn btn-warning btn-sm"
                                        title="Modifier">

                                        <i class="fa-solid fa-pen"></i>

                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.niveaux.destroy', $niveau) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Supprimer cette classe ?');">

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

                            <td colspan="4" class="text-center py-5 text-muted">

                                <i class="fa-solid fa-folder-open fa-3x mb-3"></i>

                                <br>

                                Aucune classe enregistrée.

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

    document.querySelectorAll("#tableClasses tbody tr").forEach(function(ligne){

        ligne.style.display = ligne.innerText.toLowerCase().includes(filtre)
            ? ""
            : "none";

    });

});
</script>

@endsection