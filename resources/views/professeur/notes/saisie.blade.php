@extends('layouts.professeur')

@section('titre', 'Saisie des notes')

@section('contenu')

<h1 class="mb-1">Saisie des notes — {{ $cour->nom }}</h1>
<p class="text-muted">Classe : {{ $cour->niveau->nom ?? '—' }}</p>

<form method="POST" action="{{ route('professeur.notes.enregistrer', $cour) }}" class="bg-white p-4 rounded shadow">
    @csrf

    <input type="hidden" name="annee_scolaire_id" value="{{ $anneeActive->id ?? '' }}">

    <table class="table table-bordered table-hover">
        <thead class="table-success">
            <tr>
                <th>N°</th>
                <th>Étudiant</th>
                <th>Contrôle continu (/20)</th>
                <th>Examen (/20)</th>
                <th>Moyenne</th>
            </tr>
        </thead>

        <tbody>
            @foreach($etudiants as $index => $etudiant)

                @php
                    $note = $etudiant->notes->where('cours_id', $cour->id)->first();
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $etudiant->prenom }} {{ $etudiant->nom }}

                        <input type="hidden"
                               name="notes[{{ $index }}][student_id]"
                               value="{{ $etudiant->id }}">
                    </td>

                    <td>
                        <input
                            type="number"
                            class="form-control controle"
                            name="notes[{{ $index }}][note_controle]"
                            min="0"
                            max="20"
                            step="0.01"
                            value="{{ $note->note_controle ?? '' }}">
                    </td>

                    <td>
                        <input
                            type="number"
                            class="form-control examen"
                            name="notes[{{ $index }}][note_examen]"
                            min="0"
                            max="20"
                            step="0.01"
                            value="{{ $note->note_examen ?? '' }}">
                    </td>

                    <td>
                        <input
                            type="text"
                            class="form-control moyenne"
                            value="{{ $note->moyenne ?? '' }}"
                            readonly>
                    </td>
                </tr>

            @endforeach
        </tbody>
    </table>

    <div class="text-end">
        <button type="submit" class="btn btn-primary">
            Enregistrer les notes
        </button>
    </div>

</form>

<script>
document.querySelectorAll("tbody tr").forEach(function(row){

    const controle = row.querySelector(".controle");
    const examen = row.querySelector(".examen");
    const moyenne = row.querySelector(".moyenne");

    function calculer(){

        let c = parseFloat(controle.value) || 0;
        let e = parseFloat(examen.value) || 0;

        if(controle.value !== "" && examen.value !== ""){
            moyenne.value = ((c + e) / 2).toFixed(2);
        }else{
            moyenne.value = "";
        }
    }

    controle.addEventListener("input", calculer);
    examen.addEventListener("input", calculer);

    calculer();
});
</script>

@endsection