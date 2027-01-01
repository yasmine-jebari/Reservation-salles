@extends('layouts.app')

@section('titre', 'Utilisateurs')

@section('contenu')
<h1>Utilisateurs ({{ count($utilisateurs) }})</h1>

<form method="GET" action="/admin-utilisateurs" class="filtres">
    <label for="recherche">Recherche
        <input type="text" id="recherche" name="recherche" maxlength="100"
               placeholder="Nom ou e-mail" value="{{ $filtres['recherche'] }}">
    </label>

    <label for="role">Rôle
        <select id="role" name="role">
            <option value="">Tous</option>
            <option value="employee" @selected($filtres['role'] === 'employee')>Employé</option>
            <option value="admin" @selected($filtres['role'] === 'admin')>Administrateur</option>
        </select>
    </label>

    <div class="actions">
        <button type="submit">Filtrer</button>
        <a href="/admin-utilisateurs" class="bouton bouton-secondaire">Réinitialiser</a>
    </div>
</form>

@if (count($utilisateurs) === 0)
    <p class="vide">Aucun utilisateur ne correspond à votre recherche.</p>
@else
    <div class="table-defilement">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>E-mail</th>
                    <th>Rôle</th>
                    <th>Inscrit le</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($utilisateurs as $u)
                    <tr>
                        <td>{{ $u['id'] }}</td>
                        <td>{{ $u['name'] }}</td>
                        <td>{{ $u['email'] }}</td>
                        <td>
                            @if ($u['role'] === 'admin')
                                <span class="badge etat-a-venir">Administrateur</span>
                            @else
                                <span class="badge etat-passee">Employé</span>
                            @endif
                        </td>
                        <td>{{ $u['created_at'] ? date('d/m/Y', strtotime($u['created_at'])) : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection