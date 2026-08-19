@extends('layouts.admin')

@section('titre', 'Emploi du temps')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>

                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-calendar-days text-primary"></i>
                    Gestion des emplois du temps
                </h2>

                <p class="text-muted mb-0">
                    Consultez et gérez les créneaux horaires de chaque classe.
                </p>

            </div>

            <a href="{{ route('admin.emploi-du-temps.create') }}"
               class="btn btn-primary rounded-pill px-4">

                <i class="fa-solid fa-plus"></i>
                Ajouter un créneau

            </a>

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
                            placeholder="Rechercher une classe, un cours, une salle ou un jour..."
                            autocomplete="off">

                    </div>

                </div>

                <div class="col-lg-4 text-lg-end">

                    <span class="badge bg-primary fs-6 px-3 py-2">
                        <i class="fa-solid fa-users"></i>
                        Classes : {{ count($niveaux) }}
                    </span>

                </div>

            </div>

        </div>

    </div>

    @foreach($niveaux as $niveau)

    <div class="card border-0 shadow rounded-4 mb-4 emploi-card">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">
                <i class="fa-solid fa-users"></i>
                {{ $niveau->nom }}
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Jour</th>
                            <th>Horaire</th>
                            <th>Cours</th>
                            <th>Salle</th>
                            <th width="120" class="text-center">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($niveau->emploiDuTemps as $creneau)

                        <tr>

                            <td>
                                <span class="badge bg-info">
                                    {{ $creneau->jour }}
                                </span>
                            </td>

                            <td>
                                <i class="fa-regular fa-clock text-primary me-1"></i>

                                {{ $creneau->heure_debut }}
                                -
                                {{ $creneau->heure_fin }}
                            </td>

                            <td class="fw-semibold">
                                <i class="fa-solid fa-book text-primary me-2"></i>
                                {{ $creneau->cours->nom ?? '—' }}
                            </td>

                            <td>
                                <i class="fa-solid fa-door-open text-secondary me-1"></i>
                                {{ $creneau->salle ?? '—' }}
                            </td>

                            <td class="text-center">

                                <form method="POST"
                                      action="{{ route('admin.emploi-du-temps.destroy',$creneau) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Supprimer ce créneau ?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5" class="text-center text-muted py-5">

                                <i class="fa-solid fa-calendar-xmark fa-3x mb-3"></i>

                                <br>

                                Aucun créneau enregistré pour cette classe.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    @endforeach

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
    box-shadow:none!important;
}

#searchInput:focus{
    box-shadow:0 0 0 .15rem rgba(13,110,253,.15)!important;
}

.table td,
.table th{
    vertical-align:middle;
}

.card-header{
    border-radius:1rem 1rem 0 0!important;
}

.badge{
    font-size:.85rem;
}

</style>

<script>

document.getElementById("searchInput").addEventListener("keyup", function(){

    let filtre = this.value.toLowerCase();

    document.querySelectorAll(".emploi-card").forEach(function(card){

        let texte = card.innerText.toLowerCase();

        card.style.display = texte.includes(filtre) ? "" : "none";

    });

});

</script>

@endsection