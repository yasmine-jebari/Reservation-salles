@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
<form method="post" action="{{ url('/connexion') }}" class="carte-formulaire carte-auth">
    @csrf
    <h1>Connexion</h1>

    @error('email')
        <p role="alert">{{ $message }}</p>
    @enderror
    @error('password')
        <p role="alert">{{ $message }}</p>
    @enderror

    <label>E-mail
        <input type="email" name="email" required autofocus value="{{ old('email') }}">
    </label>

    <label>Mot de passe
        <input type="password" name="password" required>
    </label>

    <div class="actions">
        <button type="submit">Se connecter</button>
    </div>

    <p><a href="{{ url('/inscription') }}">Pas encore de compte ? S'inscrire</a></p>
</form>
@endsection