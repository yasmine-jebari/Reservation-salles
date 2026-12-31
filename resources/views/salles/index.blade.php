@extends('layouts.app')

@section('titre', 'Catalogue des salles')

@section('contenu')
<h1>Catalogue des salles</h1>

<form method="GET" action="/salles" class="filtres">
    <label for="recherche">Recherche
        <input type="text" id="recherche" name="recherche" maxlength="100"
               placeholder="Nom de salle ou bâtiment" value="{{ $filtres['recherche'] }}">
    </label>

    <label for="capacite">Capacité minimale
        <input type="number" id="capacite" name="capacite" min="0" max="9999"
               value="{{ $filtres['capacite'] }}">
    </label>

    <label for="batiment">Bâtiment
        <select id="batiment" name="batiment">
            <option value="">Tous</option>
            @foreach ($batiments as $b)
                <option value="{{ $b }}" @selected($filtres['batiment'] === $b)>{{ $b }}</option>
            @endforeach
        </select>
    </label>

    <div class="actions">
        <button type="submit">Filtrer</button>
        <a href="/salles" class="bouton bouton-secondaire">Réinitialiser</a>
    </div>
</form>

<p class="vide">{{ count($salles) }} salle(s) trouvée(s)</p>

@if (count($salles) === 0)
    <p class="vide">Aucune salle ne correspond à votre recherche.</p>
@else
    <div class="cartes">
        @foreach ($salles as $salle)
            <div class="carte carte-salle">
                <strong>{{ $salle['name'] }}</strong>
                <span>Capacité : {{ $salle['capacity'] }} personnes</span>
                <span>Bâtiment : {{ $salle['building'] ?? 'non précisé' }}</span>
                <span>Étage : {{ $salle['floor'] ?? 'non précisé' }}</span>
            </div>
        @endforeach
    </div>
@endif
@endsection