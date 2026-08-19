@extends('layouts.admin')

@section('titre', 'Paiements')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

.stat-card{
    border:none;
    border-radius:18px;
    color:#fff;
    box-shadow:0 10px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.table{
    vertical-align:middle;
}

.table thead{
    background:#2563eb;
    color:#fff;
}

.table td,
.table th{
    white-space:nowrap;
}

.search-box{
    max-width:320px;
}

.badge-type{
    font-size:13px;
    padding:8px 12px;
}

@media(max-width:768px){

    .search-box{
        max-width:100%;
        margin-top:15px;
    }

}


</style>

@php

$totalMontant=$paiements->sum('montant');

$totalPaiements=$paiements->count();

$totalEtudiants=$paiements->unique('student_id')->count();

@endphp

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

<div>

<h2 class="fw-bold">
<i class="fa-solid fa-money-bill-wave text-success"></i>

Gestion des paiements
</h2>

<small class="text-muted">
Liste de tous les paiements enregistrés.
</small>

</div>

<a href="{{ route('admin.paiements.create') }}"
class="btn btn-primary">

<i class="fa-solid fa-plus"></i>

Nouveau paiement

</a>

</div>

<div class="row g-4 mb-4">

<div class="col-lg-4 col-md-6">

<div class="stat-card p-4"
style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">

<h6>Total encaissé</h6>

<h3>

{{ number_format($totalMontant,0,',',' ') }}

GNF

</h3>

</div>

</div>

<div class="col-lg-4 col-md-6">

<div class="stat-card p-4"
style="background:linear-gradient(135deg,#16a34a,#15803d);">

<h6>Paiements enregistrés</h6>

<h3>

{{ $totalPaiements }}

</h3>

</div>

</div>

<div class="col-lg-4 col-md-12">

<div class="stat-card p-4"
style="background:linear-gradient(135deg,#ea580c,#c2410c);">

<h6>Étudiants concernés</h6>

<h3>

{{ $totalEtudiants }}

</h3>

</div>

</div>

</div>

<div class="card border-0 shadow rounded-4">

<div class="card-header bg-white">

<div class="d-flex justify-content-between align-items-center flex-wrap">

<h5 class="mb-0">

<i class="fa-solid fa-list"></i>

Liste des paiements

</h5>

<div class="search-box">

<input
type="text"
id="search"
class="form-control"
placeholder="Rechercher un étudiant ou une référence...">

</div>

</div>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>#</th>

<th>Référence</th>

<th>Étudiant</th>

<th>Type</th>

<th>Montant</th>

<th>Date</th>

<th class="text-center">
Actions
</th>

</tr>

</thead>

<tbody id="tbody">

@foreach($paiements as $paiement)

<tr>

<td>

{{ $loop->iteration }}

</td>

<td>

<strong>

{{ $paiement->reference }}

</strong>

</td>

<td>

{{ $paiement->etudiant->prenom }}

{{ $paiement->etudiant->nom }}

</td>

<td>

<span class="badge bg-primary badge-type">

{{ $paiement->typePaiement->nom }}

</span>

</td>

<td class="fw-bold text-success">

{{ number_format($paiement->montant,0,',',' ') }}

GNF

</td>

<td>

{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}

</td>

<td class="text-center">

<a
href="{{ route('admin.paiements.recu',$paiement) }}"
class="btn btn-sm btn-success">

<i class="fa-solid fa-print"></i>

</a>

<form
method="POST"
action="{{ route('admin.paiements.destroy',$paiement) }}"
class="d-inline"
onsubmit="return confirm('Supprimer ce paiement ?')">

@csrf

@method('DELETE')

<button class="btn btn-sm btn-danger">

<i class="fa-solid fa-trash"></i>

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

<div class="mt-3">

{{ $paiements->links() }}

</div>

</div>

</div>

</div>

<script>

document.getElementById('search').addEventListener('keyup',function(){

let valeur=this.value.toLowerCase();

document.querySelectorAll('#tbody tr').forEach(function(row){

row.style.display=row.innerText.toLowerCase().includes(valeur)
? ''
:'none';

});

});

</script>

@endsection