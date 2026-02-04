@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <!-- Message de confirmation -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h1>{{ $item->title }}</h1>
    <p>{{ $item->description }}</p>
    <p>Prix de départ : <strong>{{ $item->starting_price }} €</strong></p>
    <p>Nombre d'enchères : {{ $item->bids->count() }}</p>

    @auth
        <!-- Formulaire pour enchérir -->
        <form method="POST" action="{{ route('bids.store', $item->id) }}">
            @csrf
            <div class="mb-3">
                <label for="amount" class="form-label">
                    Votre enchère (minimum : {{ max($item->starting_price, $item->bids->max('amount') ?? 0) }} €)
                </label>
                <input type="number" name="amount" class="form-control"
                       min="{{ max($item->starting_price, $item->bids->max('amount') ?? 0) }}" required>
            </div>
            <button type="submit" class="btn btn-success">Placer une enchère</button>
        </form>
    @else
        <p class="text-danger">
            Veuillez vous <a href="{{ route('login') }}">connecter</a> pour enchérir.
        </p>
    @endauth
<!-- Historique des enchères -->
    <h4 class="mt-4">Historique des enchères :</h4>
    @if($item->bids->count() > 0)
        <ul class="list-group">
            @foreach($item->bids as $bid)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $bid->user->name }}</span>
                    <span><strong>{{ $bid->amount }} €</strong></span>
                    <span class="text-muted">{{ $bid->created_at->format('d/m/Y H:i') }}</span>
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-muted">Aucune enchère pour le moment.</p>
    @endif
</div>
@endsection

