@extends('layouts.app')

@section('titre', 'Calendrier des salles')

@section('contenu')
<h1>Calendrier des salles</h1>

@if (! $calendrier['reussi'])
    <p role="alert">{{ $calendrier['message'] }}</p>
@else
    @php
        $base = url('/admin/calendrier');
        $vue  = $calendrier['vue'];
        $date = $calendrier['date'];
    @endphp
    <div class="barre-outils">
        <div class="segment">
            <a href="{{ $base . '?vue=jour&date=' . $date }}" @if ($vue === 'jour') aria-current="true" @endif>Jour</a>
            <a href="{{ $base . '?vue=semaine&date=' . $date }}" @if ($vue === 'semaine') aria-current="true" @endif>Semaine</a>
        </div>

        <div class="navigation-jours">
            <a class="bouton bouton-secondaire" href="{{ $base . '?vue=' . $vue . '&date=' . $calendrier['precedent'] }}">&laquo; Précédent</a>
            <a class="bouton bouton-secondaire" href="{{ $base . '?vue=' . $vue . '&date=' . $calendrier['suivant'] }}">Suivant &raquo;</a>
        </div>
    </div>

    @foreach ($calendrier['jours'] as $jour)
        <h2>{{ $jour['libelle'] }}</h2>
        @if (empty($jour['occupations']))
            <p class="vide">Aucune occupation.</p>
        @else
            <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr><th>Salle</th><th>De</th><th>À</th><th>Type</th><th>Détail</th></tr>
                </thead>
                <tbody>
                @foreach ($jour['occupations'] as $o)
                    <tr>
                        <td>{{ $o['salle'] }}</td>
                        <td>{{ $o['debut'] }}</td>
                        <td>{{ $o['fin'] }}</td>
                        <td>
                            @if ($o['type'] === 'maintenance')
                                <span class="badge type-maintenance">Maintenance</span>
                            @else
                                <span class="badge type-reservation">Réservation</span>
                            @endif
                        </td>
                        <td>{{ $o['detail'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            </div>
        @endif
    @endforeach
@endif
@endsection