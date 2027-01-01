@php
    $lien = function (string $chemin, string $texte) {
        $actif = request()->is($chemin) ? ' aria-current="page"' : '';
        return new \Illuminate\Support\HtmlString(
            '<a href="' . e(url($chemin)) . '"' . $actif . '>' . e($texte) . '</a>'
        );
    };
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre', 'Réservation des salles')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body @class(['page-auth' => request()->is('connexion', 'inscription')])>

<header>
    <h1>
        @auth
            <a href="{{ url('/') }}">Réservation des espaces</a>
        @else
            Réservation des espaces
        @endauth
    </h1>

       @auth
    @unless (request()->is('accueil'))
    <nav>
        {{ $lien('disponibilite', 'Réserver une salle') }}
        {{-- Les autres liens seront ajoutés au fur et à mesure des pages migrées --}}
{{ $lien('mes-reservations', 'Mes réservations') }}
                       @if (auth()->user()->role === 'admin')
            {{ $lien('admin/reservations', 'Toutes les réservations') }}
            {{ $lien('admin/calendrier', 'Calendrier') }}
            {{ $lien('admin/maintenance', 'Maintenance') }}
            {{ $lien('admin/statistiques', 'Statistiques') }}
            {{ $lien('admin/abus', 'Comptes signalés') }}
            {{ $lien('admin-salles', 'Gestion des salles') }}
            {{ $lien('admin-utilisateurs', 'Utilisateurs') }}
        @endif
        {{ $lien('abuse', 'Abus') }}
        {{ $lien('profil', 'Profil') }}
        {{ $lien('salles', 'Salles') }}
        <form method="post" action="{{ url('/deconnexion') }}">
            @csrf
            <button type="submit">Déconnexion</button>
        </form>
    </nav>
       @endunless
    @endauth
</header>

<main class="container">
    @yield('contenu')
</main>

</body>
</html>