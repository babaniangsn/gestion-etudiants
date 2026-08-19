@extends('layouts.admin')

@section('titre', 'Reçu de paiement')

@section('contenu')
<style>
    .recu{
    max-width:700px;
    margin:auto;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.recu-header{
    background:blue;
    color:white;
    border-radius:20px 20px 0 0;
}

.recu table td{
    padding:10px;
}

@media print {

    /* Masquer la sidebar */
    .sidebar,
    nav,
    aside,
    .navbar,
    .menu,
    .footer,
    .btn,
    .no-print {
        display: none !important;
    }

    /* Occuper toute la largeur */
    .content,
    .main-content,
    main,
    .container,
    .container-fluid {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    body {
        background: #fff !important;
    }

    .recu {
        width: 100%;
        box-shadow: none !important;
        border: 1px solid #000;
    }
    *{
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}



</style>
<div class="recu-header text-center p-3">
    <h2 class="fw-bold">Reçu de paiment</h2>
</div>
<table class="table">

<tr class="">
    <th>Référence</th>
    <td>{{ $paiement->reference }}</td>
</tr>

<tr>
    <th>Étudiant</th>
    <td>{{ $paiement->etudiant->prenom }} {{ $paiement->etudiant->nom }}</td>
</tr>

<tr>
    <th>Type</th>
    <td>{{ $paiement->typePaiement->nom }}</td>
</tr>

<tr>
    <th>Montant</th>
    <td class="text-success fw-bold">
        {{ number_format($paiement->montant,0,',',' ') }} GNF
    </td>
</tr>

<tr>
    <th>Date</th>
    <td>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td>
</tr>

</table>

<div class="text-center mt-4">

<button onclick="window.print()" class="btn btn-success">
    <i class="fa-solid fa-print"></i>
    Imprimer
</button>

<a href="{{ route('admin.paiements.index') }}" class="btn btn-secondary">
    <i class="fa-solid fa-arrow-left"></i>
    Retour
</a>

</div>
@endsection
