@extends('layouts.app')

@section('titre', 'Gérer les maintenances')

@section('contenu')
<h1>Gérer les maintenances</h1>
<p><a href="{{ url('/admin/maintenance') }}">Bloquer une nouvelle salle</a></p>

@php $resultat = session('resultat'); @endphp
@if ($resultat)
    @if ($resultat['reussi'])
        <p class="succes">{{ $resultat['message'] }}</p>
    @else
        <p role="alert">{{ $resultat['message'] }}</p>
    @endif
@endif

@if (! $liste['reussi'])
    <p role="alert">{{ $liste['message'] }}</p>
@else
    @php
        $tableaux = ['À venir et en cours' => $liste['actives'], 'Passées' => $liste['passees']];
    @endphp
    @foreach ($tableaux as $titreTableau => $lignes)
        <h2>{{ $titreTableau }}</h2>
        @if (empty($lignes))
            <p>Aucune maintenance.</p>
        @else
            <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr><th>Salle</th><th>Début</th><th>Fin</th><th>Motif</th><th>Par</th><th>État</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($lignes as $l)
                    <tr>
                        <td>{{ $l['salle'] }}</td>
                        <td>{{ $l['debut'] }}</td>
                        <td>{{ $l['fin'] }}</td>
                        <td>{{ $l['motif'] }}</td>
                        <td>{{ $l['par'] }}</td>
                        <td>{{ $l['etat'] }}</td>
                        <td>
                            @if ($l['action'] !== null)
                                <form method="post" action="{{ url('/admin/maintenances') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ (int) $l['id'] }}">
                                    <input type="hidden" name="operation" value="{{ $l['action'] }}">
                                    <button type="submit" class="{{ $l['action'] === 'supprimer' ? 'bouton-danger' : 'bouton-secondaire' }}">
                                        {{ $l['action'] === 'supprimer' ? 'Supprimer' : 'Terminer maintenant' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            </div>
        @endif
    @endforeach
@endif
@endsection