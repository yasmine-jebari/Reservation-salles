@extends('layouts.app')

@section('titre', 'Mon profil')

@section('contenu')
<form method="post" action="{{ url('/profil') }}" class="carte-formulaire">
    @csrf
    <h1>Mon profil</h1>

    @if (session('resultat'))
        <p role="status">{{ session('resultat') }}</p>
    @endif
    @error('profil')
        <p role="alert">{{ $message }}</p>
    @enderror

    <label>Nom
        <input type="text" name="name" required value="{{ old('name', $utilisateur->name) }}">
    </label>

    <label>E-mail
        <input type="email" name="email" required value="{{ old('email', $utilisateur->email) }}">
    </label>

    <fieldset>
        <legend>Changer le mot de passe (optionnel)</legend>
        <label>Mot de passe actuel
            <input type="password" name="current_password">
        </label>
        <label>Nouveau mot de passe
            <input type="password" name="new_password" minlength="8">
        </label>
    </fieldset>

    <div class="actions">
        <button type="submit">Enregistrer</button>
    </div>
</form>
@endsection