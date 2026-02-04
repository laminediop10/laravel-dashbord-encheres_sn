@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Mon profil</h2>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <!-- Formulaire de mise à jour -->
     <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

        <div class="mb-3">
            <label for="name">Nom</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label for="password">Nouveau mot de passe</label>
            <input id="password" type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control">
        </div>

        <div class="mb-3">
        <label for="avatar">Photo de profil</label>
        <input id="avatar" type="file" name="avatar" class="form-control">
        @if($user->avatar)
            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="mt-2 rounded-circle" width="100">
        @endif
    </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>

    <!-- Suppression du compte -->
    <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger"
                onclick="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ?')">
            Supprimer mon compte
        </button>
    </form>
</div>
@endsection

