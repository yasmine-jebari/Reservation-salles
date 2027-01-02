@extends('layouts.app')

@section('titre', "Vérification de l'e-mail")

@section('contenu')
<div class="carte-formulaire carte-auth">
    <h1>Vérifiez votre e-mail</h1>
    <p>Un code à 6 chiffres a été envoyé à <strong>{{ $email }}</strong>. Il est valable 15 minutes.</p>

    @if (session('succes'))
        <p class="succes">{{ session('succes') }}</p>
    @endif
    @error('code')
        <p role="alert">{{ $message }}</p>
    @enderror

    <form method="post" action="{{ url('/verification-email') }}">
        @csrf
        <label>Code de vérification
            <input type="text" name="code" required autofocus inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code">
        </label>
        <div class="actions">
            <button type="submit">Valider</button>
        </div>
    </form>

    <form method="post" action="{{ url('/verification-email/renvoyer') }}">
        @csrf
        <div class="actions">
            <button type="submit" class="bouton-secondaire">Renvoyer le code</button>
        </div>
    </form>

    <p><a href="{{ url('/connexion') }}">Retour à la connexion</a></p>
</div>
@endsection