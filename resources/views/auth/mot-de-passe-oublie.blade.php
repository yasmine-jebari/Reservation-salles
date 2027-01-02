@extends('layouts.app')

@section('titre', 'Mot de passe oublié')

@section('contenu')
<form method="post" action="{{ url('/mot-de-passe-oublie') }}" class="carte-formulaire carte-auth">
    @csrf
    <h1>Mot de passe oublié</h1>
    <p>Saisissez votre e-mail : vous recevrez un lien pour choisir un nouveau mot de passe.</p>

    @if (session('succes'))
        <p class="succes">{{ session('succes') }}</p>
    @endif
    @error('email')
        <p role="alert">{{ $message }}</p>
    @enderror

    <label>E-mail
        <input type="email" name="email" required autofocus value="{{ old('email') }}">
    </label>

    <div class="actions">
        <button type="submit">Envoyer le lien</button>
    </div>

    <p><a href="{{ url('/connexion') }}">Retour à la connexion</a></p>
</form>
@endsection