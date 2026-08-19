@extends('layouts.admin')

@section('titre', 'Saisie des notes')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<style>
.card-note{
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,.08);
}

.table thead{
    background:#2563eb;
    color:#fff;
}

.table th,
.table td{
    vertical-align: middle;
}

.table input{
    text-align:center;
}

.moyenne{
    font-weight:bold;
    font-size:15px;
}

.text-faible{
    color:#dc3545;
}

.text-moyen{
    color:#fd7e14;
}

.text-bon{
    color:#198754;
}

.info-box{
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    margin-bottom:20px;
}

.info-box div{
    margin-bottom:10px;
}

@media(max-width:768px){

    .info-box{
        display:block;
    }

    h3{
        font-size:22px;
    }

}
</style>

<div class="card card-note">

    <div class="card-header bg-primary text-white">

        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h3 class="mb-1">
                    <i class="fa-solid fa-book"></i>
                    {{ $cour->nom }}
                </h3>

                <small>
                    Classe :
                    {{ $cour->niveau->nom ?? 'Non définie' }}
                </small>

            </div>

            <div>

                <input
                    type="text"
                    id="search"
                    class="form-control"
                    placeholder="Rechercher un étudiant...">

            </div>

        </div>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <div class="info-box">

            <div>

                <strong>Cours :</strong>

                {{ $cour->nom }}

            </div>

            <div>

                <strong>Classe :</strong>

                {{ $cour->niveau->nom ?? '-' }}

            </div>

            <div>

                <strong>Année scolaire :</strong>

                {{ $anneeActive->nom ?? 'Non définie' }}

            </div>

        </div>

        <form method="POST"
              action="{{ route('admin.notes.enregistrer',$cour) }}">

            @csrf

            <input
                type="hidden"
                name="annee_scolaire_id"
                value="{{ $anneeActive->id ?? '' }}">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>

                    <tr>

                        <th>#</th>

                        <th>Matricule</th>

                        <th>Étudiant</th>

                        <th width="180">Contrôle (/20)</th>

                        <th width="180">Examen (/20)</th>

                        <th width="120">Moyenne</th>

                    </tr>

                    </thead>

                    <tbody id="tbody">

                    @foreach($etudiants as $index=>$etudiant)

                        @php

                            $note=$etudiant->notes->first();

                            $controle=$note->note_controle ?? '';

                            $examen=$note->note_examen ?? '';

                        @endphp

                        <tr>

                            <td>

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                {{ $etudiant->matricule }}

                            </td>

                            <td>

                                {{ $etudiant->prenom }}

                                {{ $etudiant->nom }}

                                <input
                                    type="hidden"
                                    name="notes[{{ $index }}][student_id]"
                                    value="{{ $etudiant->id }}">

                            </td>

                            <td>

                                <input

                                    type="number"

                                    step="0.01"

                                    min="0"

                                    max="20"

                                    class="form-control controle"

                                    name="notes[{{ $index }}][note_controle]"

                                    value="{{ $controle }}">

                            </td>

                            <td>

                                <input

                                    type="number"

                                    step="0.01"

                                    min="0"

                                    max="20"

                                    class="form-control examen"

                                    name="notes[{{ $index }}][note_examen]"

                                    value="{{ $examen }}">

                            </td>

                            <td>

                                <span class="moyenne">

                                    {{ $note->moyenne ?? '0.00' }}

                                </span>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

            <div class="text-end">

                <button class="btn btn-success btn-lg">

                    <i class="fa-solid fa-floppy-disk"></i>

                    Enregistrer toutes les notes

                </button>

            </div>

        </form>

    </div>

</div>

<script>

document.getElementById('search').addEventListener('keyup',function(){

    let valeur=this.value.toLowerCase();

    document.querySelectorAll('#tbody tr').forEach(function(row){

        row.style.display=row.innerText.toLowerCase().includes(valeur)
            ? ''
            : 'none';

    });

});

document.querySelectorAll("#tbody tr").forEach(function(row){

    const controle=row.querySelector(".controle");

    const examen=row.querySelector(".examen");

    const moyenne=row.querySelector(".moyenne");

    function calcul(){

        let c=parseFloat(controle.value)||0;

        let e=parseFloat(examen.value)||0;

        let m=((c*0.4)+(e*0.6)).toFixed(2);

        moyenne.innerHTML=m;

        moyenne.className="moyenne";

        if(m<10){

            moyenne.classList.add("text-faible");

        }else if(m<12){

            moyenne.classList.add("text-moyen");

        }else{

            moyenne.classList.add("text-bon");

        }

    }

    controle.addEventListener("input",calcul);

    examen.addEventListener("input",calcul);

    calcul();

});

</script>

@endsection