@extends('layouts.app')

@section('titre', 'Accueil')

@php
    // [route, titre, description]
    $espace = [
        ['disponibilite',    'Réserver une salle',   'Vérifier si une salle est libre, puis la réserver.'],
        ['mes-reservations', 'Mes réservations',     'Consulter ou annuler vos réservations.'],
        ['salles',           'Catalogue des salles', 'Parcourir et rechercher les salles.'],
        ['profil',           'Mon profil',           'Modifier votre nom, votre e-mail ou votre mot de passe.'],
    ];

    $admin = [
        ['admin/reservations', 'Toutes les réservations', 'Liste filtrable de toutes les réservations.'],
        ['admin/calendrier',   'Calendrier',              'Occupation des salles par jour ou par semaine.'],
        ['admin/maintenance',  'Maintenance',             'Bloquer une salle pendant une période.'],
        ['admin/statistiques', 'Statistiques',            "Taux d'occupation des salles."],
        ['admin-utilisateurs', 'Utilisateurs',            'Liste des comptes enregistrés.'],
        ['admin-salles',       'Gestion des salles',      'Ajouter ou modifier les salles.'],
        ['admin/abus',         'Comptes signalés',        'Comptes bloqués pour annulations répétées.'],
    ];
@endphp

@section('contenu')
<h1>Bonjour {{ $u['name'] }}</h1>
<p>Que voulez-vous faire ?</p>

<h2>Mon espace</h2>
<div class="cartes">
    @foreach ($espace as $carte)
        <a class="carte" href="{{ url('/' . $carte[0]) }}">
            <strong>{{ $carte[1] }}</strong>
            <span>{{ $carte[2] }}</span>
        </a>
    @endforeach
</div>

@if ($u['role'] === 'admin')
    <h2>Administration</h2>
    <div class="cartes">
        @foreach ($admin as $carte)
            <a class="carte" href="{{ url('/' . $carte[0]) }}">
                <strong>{{ $carte[1] }}</strong>
                <span>{{ $carte[2] }}</span>
            </a>
        @endforeach
    </div>
@endif

<form method="post" action="{{ url('/deconnexion') }}">
    @csrf
    <button type="submit" class="bouton-secondaire">Déconnexion</button>
</form>
@endsection