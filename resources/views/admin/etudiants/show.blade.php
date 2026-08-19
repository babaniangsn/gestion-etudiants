@extends('layouts.admin')

@section('titre', 'Fiche étudiant')

@section('contenu')

<div class="container-fluid">

    <div class="card shadow border-0 rounded-4">

        <div class="card-body">

            <div class="row">

                <div class="col-md-3 text-center">

                    @if($etudiant->photo)
                        <img src="{{ asset('storage/'.$etudiant->photo) }}"
                             class="img-fluid rounded-circle mb-3"
                             width="180">
                    @else
                        <img src="{{ asset('images/default-user.png') }}"
                             class="img-fluid rounded-circle mb-3"
                             width="180">
                    @endif

                    <h4>{{ $etudiant->prenom }} {{ $etudiant->nom }}</h4>

                    <span class="badge bg-primary">
                        {{ $etudiant->niveau->nom }}
                    </span>

                </div>

                <div class="col-md-9">

                    <table class="table table-bordered">

                        <tr>
                            <th>Matricule</th>
                            <td>{{ $etudiant->matricule }}</td>
                        </tr>

                        <tr>
                            <th>Date de naissance</th>
                            <td>{{ $etudiant->date_naissance }}</td>
                        </tr>

                        <tr>
                            <th>Téléphone</th>
                            <td>{{ $etudiant->telephone }}</td>
                        </tr>

                        <tr>
                            <th>Adresse</th>
                            <td>{{ $etudiant->adresse }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>{{ $etudiant->user->email }}</td>
                        </tr>

                    </table>

                    <a href="{{ route('admin.etudiants.edit',$etudiant) }}"
                        class="btn btn-warning">
                        Modifier
                    </a>

                    <a href="{{ route('admin.etudiants.index') }}"
                        class="btn btn-secondary">
                        Retour
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>
<div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">
            <i class="fa-solid fa-money-bill-wave"></i>
            Historique des paiements
        </h5>
    </div>

    <div class="card-body">

        @if($etudiant->paiements->count())

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Motif</th>
                        <th>Mode</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($etudiant->paiements as $paiement)

                    <tr>

                        <td>{{ $paiement->created_at->format('d/m/Y') }}</td>

                        <td class="fw-bold text-success">
                            {{ number_format($paiement->montant,0,',',' ') }} F
                        </td>

                        <td>{{ $paiement->motif }}</td>

                        <td>{{ $paiement->mode_paiement }}</td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        @else

            <div class="alert alert-warning mb-0">
                Aucun paiement enregistré.
            </div>

        @endif

    </div>
</div>

<div class="row mb-4">

    <div class="col-md-4">

        <div class="card bg-primary text-white">

            <div class="card-body">

                <h6>Total payé</h6>

                <h3>
                    {{ number_format($etudiant->paiements->sum('montant'),0,',',' ') }} F
                </h3>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card bg-warning text-dark">

            <div class="card-body">

                <h6>Nombre de paiements</h6>

                <h3>{{ $etudiant->paiements->count() }}</h3>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card bg-success text-white">

            <div class="card-body">

                <h6>Dernier paiement</h6>

                <h3>

                    {{ optional($etudiant->paiements->last())->created_at?->format('d/m/Y') ?? '-' }}

                </h3>

            </div>

        </div>

    </div>

</div>

@endsection