@extends('layouts.etudiant')

@section('titre', 'Mon bulletin')

@section('contenu')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<div class="container my-4">

    <!-- Bouton imprimer -->
    <div class="text-end mb-3 no-print">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fa-solid fa-print"></i> Imprimer le bulletin
        </button>
    </div>

    <!-- En-tête -->
    <div class="card shadow border-0 mb-4 print-header">
        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-2 text-center">

                </div>

                <div class="col-md-8 text-center">
                    <h2 class="fw-bold">ISI (Institut Supérieur d'Informatique)</h2>
                    <h5>BULLETIN DE NOTES</h5>

                    <p class="mb-0">
                        Année scolaire :
                        <strong>{{ $anneeActive->libelle ?? 'Non définie' }}</strong>
                    </p>
                </div>

                <div class="col-md-2 text-center">
                </div>

            </div>

        </div>
    </div>

    <!-- Informations étudiant -->
    <div class="card shadow border-0 mb-4 rounded">

        <div class="card-header bg-primary text-white text-center">
            Bultin de notes
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-6">
                    <p><strong>Nom :</strong> {{ auth()->user()->etudiant->prenom }} {{ auth()->user()->etudiant->nom }}</p>
                    <p><strong>Matricule :</strong> {{ auth()->user()->etudiant->matricule }}</p>
                </div>

                <div class="col-6">
                    <p><strong>Classe :</strong> {{ auth()->user()->etudiant->niveau->nom }}</p>
                    <p><strong>Date de naissance :</strong> {{ auth()->user()->etudiant->date_naissance }}</p>
                </div>

            </div>

        </div>

    </div>

    <!-- Tableau -->
    <div class="card shadow border-0 rounded mb-4">

        <div class="card-header bg-success text-white">
            Détail des notes
        </div>

        <div class="card-body p-0">

            <table class="table table-bordered table-hover mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Matière</th>
                        <th class="text-center">Coef</th>
                        <th class="text-center">Devoir</th>
                        <th class="text-center">Examen</th>
                        <th class="text-center">Moyenne</th>
                        <th class="text-center">Mention</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($notes as $note)

                    <tr>

                        <td>{{ $note->cours->nom }}</td>

                        <td class="text-center">
                            {{ $note->cours->coefficient }}
                        </td>

                        <td class="text-center">
                            {{ $note->note_controle }}/20
                        </td>

                        <td class="text-center">
                            {{ $note->note_examen }}/20
                        </td>

                        <td class="text-center fw-bold">
                            {{ number_format($note->moyenne,2) }}/20
                        </td>

                        <td class="text-center">

                            @if($note->moyenne>=16)

                            <span class="badge bg-success">
                                Excellent
                            </span>

                            @elseif($note->moyenne>=14)

                            <span class="badge bg-primary">
                                Très Bien
                            </span>

                            @elseif($note->moyenne>=12)

                            <span class="badge bg-info">
                                Bien
                            </span>

                            @elseif($note->moyenne>=10)

                            <span class="badge bg-warning text-dark">
                                Assez Bien
                            </span>

                            @else

                            <span class="badge bg-danger">
                                Insuffisant
                            </span>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center p-5">

                            Aucun bulletin disponible.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- Résultat -->
    <div class="row mt-3 text-center resultat">

        <div class="col-4">
            <div class="border rounded p-2">
                <strong>Moyenne générale</strong><br>
                <span class="fs-5 fw-bold">
                    {{ number_format($moyenneGenerale,2) }}/20
                </span>
            </div>
        </div>

        <div class="col-4">
            <div class="border rounded p-2">
                <strong>Mention</strong><br>

                @if($moyenneGenerale>=16)
                Excellent
                @elseif($moyenneGenerale>=14)
                Très Bien
                @elseif($moyenneGenerale>=12)
                Bien
                @elseif($moyenneGenerale>=10)
                Assez Bien
                @else
                Insuffisant
                @endif

            </div>
        </div>

        <div class="col-4">
            <div class="border rounded p-2">
                <strong>Décision</strong><br>

                @if($moyenneGenerale>=10)
                <span class="text-success fw-bold">ADMIS</span>
                @else
                <span class="text-danger fw-bold">AJOURNÉ</span>
                @endif

            </div>
        </div>

    </div>




</div>

<style>
    @page {
        size: A4 portrait;
        margin: 8mm;
    }

    body {
        background: #f4f6f9;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
    }

    .container {
        max-width: 100%;
    }

    .card {
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .card-header {
        padding: 8px 15px;
        font-size: 15px;
        font-weight: bold;
    }

    .card-body {
        padding: 10px 15px;
    }

    h2 {
        font-size: 22px;
        margin-bottom: 3px;
    }

    h4 {
        font-size: 18px;
        margin-bottom: 3px;
    }

    h5 {
        font-size: 16px;
    }

    h6 {
        font-size: 14px;
    }

    p {
        margin-bottom: 4px;
    }

    .table {
        margin-bottom: 0;
    }

    .table th,
    .table td {
        padding: 6px;
        text-align: center;
        vertical-align: middle;
        font-size: 12px;
    }

    .badge {
        font-size: 11px;
        padding: 4px 8px;
    }

    .no-print {
        display: block;
    }

    hr {
        margin: 15px 0;
    }


    @media print {

        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        body {
            background: #fff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Masquer les éléments inutiles */
        .no-print,
        nav,
        .navbar,
        .sidebar,
        header,
        footer {
            display: none !important;
        }

        /* Afficher le contenu du bulletin */
        .container,
        .container-fluid,
        .card,
        .card-body,
        .print-header {
            display: block !important;
            visibility: visible !important;
        }

        /* Conserver les couleurs */
        .bg-primary {
            background: #0d6efd !important;
            color: #fff !important;
        }

        .bg-success {
            background: #198754 !important;
            color: #fff !important;
        }

        .bg-warning {
            background: #ffc107 !important;
            color: #000 !important;
        }

        .bg-danger {
            background: #dc3545 !important;
            color: #fff !important;
        }

        .bg-info {
            background: #0dcaf0 !important;
            color: #000 !important;
        }

        .bg-dark {
            background: #212529 !important;
            color: #fff !important;
        }

        .badge {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            border: none !important;
        }

        .card {
            box-shadow: none !important;
            page-break-inside: avoid;
        }

        /* Résultat sur une seule ligne */
        .resultat {
            display: flex !important;
            flex-wrap: nowrap !important;
        }

        .resultat>div {
            width: 33.333% !important;
            flex: 0 0 33.333% !important;
        }


    }
</style>

@endsection