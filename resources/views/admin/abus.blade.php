@extends('layouts.app')

@section('titre', 'Comptes signalés')

@section('contenu')
<h1>Comptes signalés</h1>
<p>Un compte est signalé après trois annulations sans qu'aucune réservation ait été honorée entre-temps. Tant qu'il est signalé, il ne peut plus réserver. Vous pouvez le remettre à zéro après examen.</p>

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
@elseif (empty($liste['comptes']))
    <p class="vide">Aucun compte signalé.</p>
@else
    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Utilisateur</th><th>Signalé le</th><th></th></tr>
        </thead>
        <tbody>
        @foreach ($liste['comptes'] as $c)
            <tr>
                <td>{{ $c['name'] }}<br><small>{{ $c['email'] }}</small></td>
                <td>{{ date('d/m/Y H:i', strtotime($c['updated_at'])) }}</td>
                <td>
                    <form method="post" action="{{ url('/admin/abus') }}">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ (int) $c['id'] }}">
                        <button type="submit" class="bouton-secondaire">Remettre à zéro</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
@endif
@endsection