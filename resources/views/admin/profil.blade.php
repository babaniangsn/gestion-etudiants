@extends('layouts.admin')

@section('titre','Mon profil')

@section('contenu')

<div class="card shadow border-0 rounded-4">

    <div class="card-header bg-primary text-white">
        <h4>Mon profil</h4>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('admin.profil.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nom</label>
                <input type="text"
                       class="form-control"
                       name="name"
                       value="{{ auth()->user()->name }}">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email"
                       class="form-control"
                       name="email"
                       value="{{ auth()->user()->email }}">
            </div>

            <button class="btn btn-primary">
                Enregistrer
            </button>

        </form>

    </div>

</div>

@endsection