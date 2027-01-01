@extends('layouts.app')

@section('titre', 'Statistiques')

@section('contenu')
<h1>Statistiques</h1>

@include('admin._taux_occupation')
@include('admin._kpis', ['kpis' => $kpis])
@include('admin._graphiques', ['graphiques' => $graphiques])
@include('admin._graphiques', ['graphiques' => $graphiques, 'kpis' => $kpis])
@include('admin._classement_salles')
@endsection