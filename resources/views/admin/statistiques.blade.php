@extends('layouts.app')

@section('titre', 'Statistiques')

@section('contenu')
<h1>Statistiques</h1>

@include('admin._taux_occupation')

@include('admin._classement_salles')
@endsection