@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Liste des items disponibles</h2>
    <ul class="list-group">
        @foreach($items as $item)
            <li class="list-group-item">
                <a href="{{ route('items.show', $item->id) }}">
                    {{ $item->title }}
                </a>
                - Prix de départ : {{ $item->starting_price }} €
            </li>
        @endforeach
    </ul>
</div>
@endsection
