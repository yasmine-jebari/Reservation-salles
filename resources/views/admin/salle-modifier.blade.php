@extends('layouts.app')

@section('titre', 'Modifier une salle')

@section('contenu')
@php
    $coches = old('equipements') !== null
        ? array_map('intval', (array) old('equipements'))
        : $salle['equipement_ids'];
@endphp

<h1>Modifier la salle « {{ $salle['name'] }} »</h1>

@if (session('resultat') && !session('resultat')['ok'])
    <p role="alert">{{ session('resultat')['message'] }}</p>
@endif

<form method="POST" action="/admin-salles/{{ $salle['id'] }}/modifier" class="carte-formulaire">
    @csrf
    <label for="nom">Nom
        <input type="text" id="nom" name="nom" maxlength="100" required value="{{ old('nom', $salle['name']) }}">
    </label>
    <label for="capacite">Capacité
        <input type="number" id="capacite" name="capacite" min="1" max="9999" required value="{{ old('capacite', $salle['capacity']) }}">
    </label>
    <label for="batiment">Bâtiment
        <input type="text" id="batiment" name="batiment" maxlength="100" value="{{ old('batiment', $salle['building']) }}">
    </label>
    <label for="etage">Étage
        <input type="number" id="etage" name="etage" min="-5" max="50" value="{{ old('etage', $salle['floor']) }}">
    </label>
    <label for="prix">Prix par heure (DH)
        <input type="number" id="prix" name="prix" min="0" max="99999.99" step="0.01" value="{{ old('prix', $salle['price_per_hour']) }}">
    </label>

    <fieldset>
        <legend>Équipements</legend>
        @forelse ($equipements as $e)
            <label class="case">
                <input type="checkbox" name="equipements[]" value="{{ $e['id'] }}" @checked(in_array((int) $e['id'], $coches, true))>
                {{ $e['name'] }}
            </label>
        @empty
            <p class="vide">Aucun équipement disponible.</p>
        @endforelse
    </fieldset>

    <div class="actions">
        <button type="submit">Enregistrer</button>
        <a href="/admin-salles" class="bouton bouton-secondaire">Annuler</a>
    </div>
</form>
@endsection