@extends('layouts.app')

@section('titre', 'Inscription')

@section('contenu')
<form method="post" action="{{ url('/inscription') }}" class="carte-formulaire carte-auth">
    @csrf
    <h1>Inscription</h1>

    @error('inscription')
        <p role="alert">{{ $message }}</p>
    @enderror

    <label>Nom
        <input type="text" name="name" required autofocus value="{{ old('name') }}">
    </label>

    <label>E-mail
        <input type="email" name="email" required value="{{ old('email') }}">
    </label>

    <label>Mot de passe
        <input type="password" name="password" minlength="8" required>
    </label>

    <label>Confirmer le mot de passe
        <input type="password" name="password_confirmation" minlength="8" required>
    </label>

    <div class="actions">
        <button type="submit">Créer mon compte</button>
    </div>

    <p><a href="{{ url('/connexion') }}">Déjà un compte ? Se connecter</a></p>
</form>
@endsection