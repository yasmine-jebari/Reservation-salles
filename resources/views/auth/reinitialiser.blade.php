@extends('layouts.app')

@section('titre', 'Nouveau mot de passe')

@section('contenu')
<form method="post" action="{{ url('/reinitialiser-mot-de-passe') }}" class="carte-formulaire carte-auth">
    @csrf
    <h1>Nouveau mot de passe</h1>

    @error('email')
        <p role="alert">{{ $message }}</p>
    @enderror
    @error('password')
        <p role="alert">{{ $message }}</p>
    @enderror

    <input type="hidden" name="token" value="{{ $token }}">

    <label>E-mail
        <input type="email" name="email" required value="{{ old('email', $email) }}">
    </label>

    <label>Nouveau mot de passe (8 caractères minimum)
        <input type="password" name="password" required minlength="8">
    </label>

    <label>Confirmer le mot de passe
        <input type="password" name="password_confirmation" required minlength="8">
    </label>

    <div class="actions">
        <button type="submit">Changer le mot de passe</button>
    </div>
</form>
@endsection