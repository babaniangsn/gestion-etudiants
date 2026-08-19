@extends('layouts.admin')

@section('titre', 'Appel des présences')

@section('contenu')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-user-check text-primary"></i>
                    Appel des présences
                </h2>

                <p class="text-muted mb-0">
                    <strong>Cours :</strong> {{ $cour->nom }}
                </p>
            </div>

            <a href="{{ route('admin.presences.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-left"></i>
                Retour
            </a>

        </div>
    </div>

    <!-- Choix de la date -->
    <div class="card border-0 shadow rounded-4 mb-4">

        <div class="card-body">

            <form method="GET" action="{{ route('admin.presences.appel', $cour) }}">

                <div class="row align-items-end">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calendar-days text-primary"></i>
                            Date de l'appel
                        </label>

                        <input type="date"
                               name="date"
                               value="{{ $date }}"
                               class="form-control">
                    </div>

                    <div class="col-md-3 mt-3 mt-md-0">

                        <button class="btn btn-primary rounded-pill px-4 w-100">
                            <i class="fa-solid fa-rotate"></i>
                            Actualiser
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- Liste des étudiants -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-header bg-primary text-white rounded-top-4">
            <h5 class="mb-0">
                <i class="fa-solid fa-users"></i>
                Liste des étudiants
            </h5>
        </div>

        <div class="card-body p-0">

            <form method="POST" action="{{ route('admin.presences.enregistrer', $cour) }}">
                @csrf

                <input type="hidden" name="date" value="{{ $date }}">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th width="60%">Étudiant</th>
                                <th width="40%">Présence</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($etudiants as $index => $etudiant)

                                @php($presenceActuelle = $etudiant->presences->first()->statut ?? 'present')

                                <tr>

                                    <td>

                                        <i class="fa-solid fa-user-graduate text-primary me-2"></i>

                                        {{ $etudiant->prenom }} {{ $etudiant->nom }}

                                        <input
                                            type="hidden"
                                            name="presences[{{ $index }}][student_id]"
                                            value="{{ $etudiant->id }}">

                                    </td>

                                    <td>

                                        <select
                                            name="presences[{{ $index }}][statut]"
                                            class="form-select">

                                            <option value="present"
                                                @selected($presenceActuelle=='present')>
                                                ✅ Présent
                                            </option>

                                            <option value="retard"
                                                @selected($presenceActuelle=='retard')>
                                                🟡 Retard
                                            </option>

                                            <option value="absent"
                                                @selected($presenceActuelle=='absent')>
                                                ❌ Absent
                                            </option>

                                        </select>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="p-4 border-top text-end">

                    <button type="submit"
                            class="btn btn-success rounded-pill px-5">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Enregistrer l'appel

                    </button>

                </div>

            </form>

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

.form-control,
.form-select{
    height:48px;
    border-radius:10px;
}

.form-control:focus,
.form-select:focus{
    border-color:#0d6efd;
    box-shadow:0 0 0 .15rem rgba(13,110,253,.15);
}

.table th{
    background:#f8f9fa;
    font-weight:600;
}

.btn{
    min-width:150px;
}

label{
    margin-bottom:8px;
}

</style>

@endsection