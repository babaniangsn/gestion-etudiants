@extends('layouts.admin')

@section('titre','Changer le mot de passe')

@section('contenu')

<div class="card shadow border-0 rounded-4">

    <div class="card-header bg-danger text-white">
        <h4>Changer le mot de passe</h4>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('admin.password.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Ancien mot de passe</label>
                <input type="password"
                       class="form-control"
                       name="ancien">
            </div>

            <div class="mb-3">
                <label>Nouveau mot de passe</label>
                <input type="password"
                       class="form-control"
                       name="password">
            </div>

            <div class="mb-3">
                <label>Confirmer</label>
                <input type="password"
                       class="form-control"
                       name="password_confirmation">
            </div>

            <button class="btn btn-danger">
                Modifier
            </button>

        </form>

    </div>

</div>

@endsection