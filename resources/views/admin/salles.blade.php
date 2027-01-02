@extends('layouts.app')

@section('titre', 'Gestion des salles')

@section('contenu')
@php
    $coches = array_map('intval', (array) old('equipements', []));
@endphp

<h1>Gestion des salles</h1>

@if (session('resultat'))
    @if (session('resultat')['ok'])
        <p class="succes">{{ session('resultat')['message'] }}</p>
    @else
        <p role="alert">{{ session('resultat')['message'] }}</p>
    @endif
@endif

<h2>Ajouter une salle</h2>
<form method="POST" action="/admin-salles" class="carte-formulaire">
    @csrf
    <label for="nom">Nom
        <input type="text" id="nom" name="nom" maxlength="100" required value="{{ old('nom') }}">
    </label>
    <label for="capacite">Capacité
        <input type="number" id="capacite" name="capacite" min="1" max="9999" required value="{{ old('capacite') }}">
    </label>
    <label for="batiment">Bâtiment
        <input type="text" id="batiment" name="batiment" maxlength="100" value="{{ old('batiment') }}">
    </label>
    <label for="etage">Étage
        <input type="number" id="etage" name="etage" min="-5" max="50" value="{{ old('etage') }}">
    </label>
        <label for="prix">Prix par heure (DH)
        <input type="number" id="prix" name="prix" min="0" max="99999.99" step="0.01" value="{{ old('prix') }}">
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
        <button type="submit">Ajouter</button>
    </div>
</form>

<h2>Salles ({{ count($salles) }})</h2>

@if (count($salles) === 0)
    <p class="vide">Aucune salle pour le moment.</p>
@else
    <div class="table-defilement">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Capacité</th>
                    <th>Bâtiment</th>
                    <th>Étage</th>
                    <th>Prix / heure</th>
                    <th>Équipements</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($salles as $salle)
                    <tr>
                        <td>{{ $salle['name'] }}</td>
                        <td>{{ $salle['capacity'] }}</td>
                        <td>{{ $salle['building'] ?? '—' }}</td>
                        <td>{{ $salle['floor'] ?? '—' }}</td>
                        <td>{{ (float) $salle['price_per_hour'] > 0 ? number_format((float) $salle['price_per_hour'], 2, ',', ' ') . ' DH' : 'Gratuit' }}</td>
                        <td>
                            @forelse ($salle['equipements'] as $nomEquipement)
                                <span class="badge etat-a-venir">{{ $nomEquipement }}</span>
                            @empty
                                —
                            @endforelse
                        </td>
                        <td>
                            @if ($salle['is_active'])
                                <span class="badge etat-en-cours">Active</span>
                            @else
                                <span class="badge etat-passee">Désactivée</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions-ligne">
                                <a href="/admin-salles/{{ $salle['id'] }}/modifier" class="bouton bouton-secondaire">Modifier</a>
                                <form method="POST" action="/admin-salles/{{ $salle['id'] }}/activation">
                                    @csrf
                                    @if ($salle['is_active'])
                                        <input type="hidden" name="actif" value="0">
                                        <button type="submit" class="bouton-danger">Désactiver</button>
                                    @else
                                        <input type="hidden" name="actif" value="1">
                                        <button type="submit" class="bouton-secondaire">Réactiver</button>
                                    @endif
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection