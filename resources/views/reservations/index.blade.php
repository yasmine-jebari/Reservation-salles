@extends('layouts.app')

@section('titre', 'Mes réservations')

@section('contenu')
<h1>Mes réservations</h1>

@php $resultat = session('resultat'); @endphp
@if ($resultat)
    @if ($resultat['ok'])
        <p class="succes">{{ $resultat['message'] }}</p>
    @else
        <p role="alert">{{ $resultat['message'] }}</p>
    @endif
@endif

<h2>À venir</h2>
@if (empty($aVenir))
    <p class="vide">Aucune réservation à venir.</p>
@else
    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Salle</th><th>Date</th><th>Heures</th><th>État</th><th></th></tr>
        </thead>
        <tbody>
            @foreach ($aVenir as $r)
                @include('reservations._ligne', ['r' => $r])
            @endforeach
        </tbody>
    </table>
    </div>
@endif

<h2>Passées et annulées</h2>
@if (empty($passees))
    <p class="vide">Aucune réservation passée.</p>
@else
    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Salle</th><th>Date</th><th>Heures</th><th>État</th><th></th></tr>
        </thead>
        <tbody>
            @foreach ($passees as $r)
                @include('reservations._ligne', ['r' => $r])
            @endforeach
        </tbody>
    </table>
    </div>
@endif
@endsection