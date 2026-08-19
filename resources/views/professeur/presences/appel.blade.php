@extends('layouts.professeur')

@section('titre', 'Appel')

@section('contenu')

<h1 class="mb-3">Appel — {{ $cour->nom }}</h1>
<p class="text-muted">Classe : {{ $cour->niveau->nom ?? '—' }}</p>

<form method="GET" action="{{ route('professeur.presences.appel', $cour) }}" class="mb-4">
    <div class="d-flex gap-2">
        <input type="date" name="date" value="{{ $date }}" class="form-control w-auto">
        <button class="btn btn-secondary">
            <i class="fas fa-calendar"></i> Changer la date
        </button>
    </div>
</form>

<form method="POST" action="{{ route('professeur.presences.enregistrer', $cour) }}" class="bg-white p-4 rounded shadow">
    @csrf

    <input type="hidden" name="date" value="{{ $date }}">

    <table class="table table-bordered table-hover">
        <thead class="table-success">
            <tr>
                <th>N°</th>
                <th>Étudiant</th>
                <th>Statut</th>
            </tr>
        </thead>

        <tbody>

        @foreach($etudiants as $index => $etudiant)

            @php
                $presence = $etudiant->presences
                    ->where('cours_id', $cour->id)
                    ->where('date', $date)
                    ->first();

                $presenceActuelle = $presence->statut ?? 'present';
            @endphp

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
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

                        <option value="present" @selected($presenceActuelle=='present')>
                            ✅ Présent
                        </option>

                        <option value="absent" @selected($presenceActuelle=='absent')>
                            ❌ Absent
                        </option>

                        <option value="retard" @selected($presenceActuelle=='retard')>
                            ⏰ Retard
                        </option>

                    </select>
                </td>
            </tr>

        @endforeach

        </tbody>
    </table>

    <div class="text-end">
        <button type="submit" class="btn btn-primary">
            Enregistrer l'appel
        </button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Retour
        </a>
    </div>
    

</form>

@endsection