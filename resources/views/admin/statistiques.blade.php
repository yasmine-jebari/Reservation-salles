@extends('layouts.app')

@section('titre', 'Statistiques')

@section('contenu')
<h1>Statistiques</h1>

@include('admin._taux_occupation')

{{-- Le classement des salles (partie de ton amie) viendra ici. --}}
@endsection