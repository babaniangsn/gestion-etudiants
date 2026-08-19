@extends('layouts.admin')

@section('titre', 'Enregistrer un paiement')

@section('contenu')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<div class="container-fluid">

    <!-- En-tête -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h2 class="fw-bold mb-1">
                    <i class="fa-solid fa-money-bill-wave text-success"></i>
                    Enregistrer un paiement
                </h2>

                <p class="text-muted mb-0">
                    Enregistrez le paiement d'un étudiant.
                </p>

            </div>

            <a href="{{ route('admin.paiements.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">

                <i class="fa-solid fa-arrow-left"></i>
                Retour

            </a>

        </div>

    </div>

    <!-- Formulaire -->
    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            <form method="POST" action="{{ route('admin.paiements.store') }}">

                @csrf

                <div class="row g-4">

                    <!-- Étudiant -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-user-graduate text-primary"></i>
                            Étudiant
                        </label>

                        <select name="student_id" class="form-select" required>

                            <option value="">-- Choisir --</option>

                            @foreach($etudiants as $etudiant)

                                <option value="{{ $etudiant->id }}">
                                    {{ $etudiant->prenom }} {{ $etudiant->nom }}
                                    ({{ $etudiant->matricule }})
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Type -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-credit-card text-success"></i>
                            Type de paiement
                        </label>

                        <select name="payment_type_id" class="form-select" required>

                            <option value="">-- Choisir --</option>

                            @foreach($typesPaiement as $type)

                                <option
                                    value="{{ $type->id }}"
                                    data-montant="{{ $type->montant }}">

                                    {{ $type->nom }}
                                    ({{ number_format($type->montant,0,',',' ') }} F CFA)

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Montant -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-sack-dollar text-warning"></i>
                            Montant (F CFA)
                        </label>

                        <input
                            type="number"
                            name="montant"
                            class="form-control"
                            placeholder="Montant"
                            required>

                    </div>

                    <!-- Date -->
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-calendar-days text-primary"></i>
                            Date du paiement
                        </label>

                        <input
                            type="date"
                            name="date_paiement"
                            class="form-control"
                            value="{{ date('Y-m-d') }}"
                            required>

                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.paiements.index') }}"
                       class="btn btn-outline-secondary rounded-pill px-4">

                        <i class="fa-solid fa-xmark"></i>
                        Annuler

                    </a>

                    <button type="submit"
                            class="btn btn-success rounded-pill px-4">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Enregistrer

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const type = document.querySelector('select[name="payment_type_id"]');
    const montant = document.querySelector('input[name="montant"]');

    type.addEventListener('change', function () {

        let option = this.options[this.selectedIndex];

        montant.value = option.dataset.montant ?? '';

    });

});

</script>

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

label{
    margin-bottom:8px;
}

.btn{
    min-width:140px;
}

</style>

@endsection