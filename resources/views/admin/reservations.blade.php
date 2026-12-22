@extends('layouts.app')

@section('titre', 'Toutes les réservations')

@section('contenu')
<h1>Toutes les réservations ({{ count($reservations) }})</h1>

<form method="get" action="{{ url('/admin/reservations') }}" class="filtres">
    <label>Du <input type="date" name="du" value="{{ $filtres['du'] }}"></label>
    <label>Au <input type="date" name="au" value="{{ $filtres['au'] }}"></label>
    <label>Salle
        <select name="salle_id">
            <option value="0">Toutes</option>
            @foreach ($salles as $s)
                <option value="{{ $s->id }}" @selected((int) $filtres['salle_id'] === (int) $s->id)>
                    {{ $s->name }}
                </option>
            @endforeach
        </select>
    </label>
    <label>Statut
        <select name="statut">
            <option value="">Tous</option>
            <option value="confirmed" @selected($filtres['statut'] === 'confirmed')>Confirmée</option>
            <option value="cancelled" @selected($filtres['statut'] === 'cancelled')>Annulée</option>
        </select>
    </label>
    <label>Utilisateur <input type="text" name="q" value="{{ $filtres['q'] }}" placeholder="nom ou e-mail"></label>
    <button type="submit">Filtrer</button>
    <a href="{{ url('/admin/reservations') }}">Réinitialiser</a>
</form>

@php
    $classes = ['Annulée' => 'annulee', 'Passée' => 'passee', 'À venir' => 'a-venir', 'En cours' => 'en-cours'];
@endphp

<div style="overflow-x:auto">
<table>
    <thead>
        <tr><th>#</th><th>Utilisateur</th><th>Salle</th><th>Début</th><th>Fin</th><th>Durée</th><th>État</th></tr>
    </thead>
    <tbody>
    @forelse ($reservations as $r)
        <tr>
            <td>{{ (int) $r['id'] }}</td>
            <td>{{ $r['user_name'] }}<br><small>{{ $r['email'] }}</small></td>
            <td>{{ $r['room_name'] }}</td>
            <td>{{ date('d/m/Y H:i', strtotime($r['starts_at'])) }}</td>
            <td>{{ date('d/m/Y H:i', strtotime($r['ends_at'])) }}</td>
            <td>{{ $r['duree'] }}</td>
            <td><span class="badge etat-{{ $classes[$r['etat']] ?? 'passee' }}">{{ $r['etat'] }}</span></td>
        </tr>
    @empty
        <tr><td colspan="7">Aucune réservation trouvée.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection