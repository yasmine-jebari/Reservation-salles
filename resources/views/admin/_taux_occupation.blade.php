<h2>Taux d'occupation</h2>

<form method="get" action="{{ url('/admin/statistiques') }}" class="filtres">
    <label>Du
        <input type="datetime-local" name="du" value="{{ $du }}" required>
    </label>
    <label>Au
        <input type="datetime-local" name="au" value="{{ $au }}" required>
    </label>
    <button type="submit">Calculer</button>
</form>

@if (! $taux['reussi'])
    <p role="alert">{{ $taux['message'] }}</p>
@else
    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Salle</th><th>Temps réservé</th><th>Temps réservable</th><th>Taux</th></tr>
        </thead>
        <tbody>
        @foreach ($taux['salles'] as $ligne)
            @php
                // Largeur de la barre : on lit le nombre dans le texte du taux (ex. "50 %")
                $largeur = 0;
                if (preg_match('/\d+(?:[.,]\d+)?/', (string) $ligne['taux'], $m)) {
                    $largeur = min(100, (float) str_replace(',', '.', $m[0]));
                }
            @endphp
            <tr>
                <td>{{ $ligne['nom'] }}</td>
                <td>{{ $ligne['occupe'] }}</td>
                <td>{{ $ligne['reservable'] }}</td>
                <td>
                    {{ $ligne['taux'] }}
                    @if ($largeur > 0)
                        <div class="barre"><span style="width: {{ (float) $largeur }}%"></span></div>
                    @endif
                </td>
            </tr>
        @endforeach
            <tr class="total">
                <th>{{ $taux['global']['nom'] }}</th>
                <th>{{ $taux['global']['occupe'] }}</th>
                <th>{{ $taux['global']['reservable'] }}</th>
                <th>{{ $taux['global']['taux'] }}</th>
            </tr>
        </tbody>
    </table>
    </div>
@endif