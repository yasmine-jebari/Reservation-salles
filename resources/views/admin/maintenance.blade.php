@extends('layouts.app')

@section('titre', 'Bloquer une salle (maintenance)')

@section('contenu')
<h1>Bloquer une salle pour maintenance</h1>
<p><a class="bouton bouton-secondaire" href="{{ url('/admin/maintenances') }}">Gérer les maintenances</a></p>

@php $resultat = session('resultat'); @endphp
@if ($resultat)
    @if ($resultat['reussi'])
        <p class="succes">{{ $resultat['message'] }}</p>
    @else
        <p role="alert">{{ $resultat['message'] }}</p>
    @endif
@endif

<form method="post" action="{{ url('/admin/maintenance') }}" class="carte-formulaire">
    @csrf

    <label>Salle
        <select name="salle" required>
            @foreach ($salles as $salle)
                <option value="{{ $salle->id }}" @selected(old('salle') == $salle->id)>
                    {{ $salle->name }}
                </option>
            @endforeach
        </select>
    </label>

    <label>Date
        <input type="date" name="date" value="{{ old('date') }}" required>
    </label>

    <label>Début
        <input type="time" name="debut" value="{{ old('debut') }}" required>
    </label>

    <label>Fin
        <input type="time" name="fin" value="{{ old('fin') }}" required>
    </label>

    <label>Motif
        <input type="text" name="motif" maxlength="255" value="{{ old('motif') }}" required>
    </label>

    <button type="submit">Bloquer la salle</button>
</form>
@endsection