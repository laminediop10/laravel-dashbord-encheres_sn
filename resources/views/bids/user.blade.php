@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Mes enchères</h2>

    @if($bids->count() > 0)
        <ul class="list-group">
            @foreach($bids as $bid)
            @php
        // On récupère le montant le plus élevé pour l'item associé
        $highestBid = $bid->item->bids->max('amount');
            @endphp

                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $bid->item->title }}</span>
                    <span><strong>{{ $bid->amount }} €</strong></span>
                    <span class="text-muted">{{ $bid->created_at->format('d/m/Y H:i') }}</span>
                     <!-- Statut -->
                    @if($bid->amount == $highestBid)
                        <span class="badge bg-success">Enchère gagnante</span>
                    @else
                        <span class="badge bg-danger">Enchère dépassée</span>
                    @endif
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-muted">Vous n’avez placé aucune enchère pour le moment.</p>
    @endif
</div>
@endsection
