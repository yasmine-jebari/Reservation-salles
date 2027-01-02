@extends('layouts.app')

@section('titre', 'Réserver une salle')

@section('contenu')
<h1>Réserver une salle</h1>
<p>Choisissez une salle et un créneau, vérifiez qu'il est libre, puis réservez.</p>

<form method="post" action="{{ url('/disponibilite') }}" class="carte-formulaire">
    @csrf

    <label for="salle">Choisir une salle
        <select name="salle" id="salle" required>
            <option value="">-- Sélectionner une salle --</option>
            @foreach ($salles as $salle)
                <option value="{{ $salle->id }}" @selected(old('salle') == $salle->id)>
                     {{ $salle->name }} - {{ $salle->capacity }} personnes - {{ $salle->building }} - {{ (float) $salle->price_per_hour > 0 ? number_format((float) $salle->price_per_hour, 2, ',', ' ') . ' DH/h' : 'Gratuit' }}
                </option>
            @endforeach
        </select>
    </label>

    <label>Date
        <input type="date" name="date" required value="{{ old('date') }}">
    </label>

    <label>Heure de début
        <input type="time" name="debut" required value="{{ old('debut') }}">
    </label>

    <label>Heure de fin
        <input type="time" name="fin" required value="{{ old('fin') }}">
    </label>

    <div class="actions">
        <button type="submit">Vérifier</button>
        <button type="submit" class="bouton-secondaire" formaction="{{ url('/reservations') }}">Réserver</button>
    </div>
</form>

@php $resultat = session('resultat'); @endphp
@if ($resultat)
    @if ($resultat['libre'])
        <p class="succes">{{ $resultat['message'] }}</p>
    @else
        <p role="alert">{{ $resultat['message'] }}</p>
    @endif
@endif

<script src="{{ asset('js/reservation.js') }}"></script>
@endsection