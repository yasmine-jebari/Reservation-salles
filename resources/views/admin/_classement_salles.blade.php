<h2>Salles les plus demandées</h2>

@if (!$classement['reussi'])
    <p role="alert">{{ $classement['message'] }}</p>
@elseif (count($classement['lignes']) === 0)
    <p class="vide">Aucune salle active.</p>
@else
    <div class="table-defilement">
        <table>
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Salle</th>
                    <th>Réservations</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($classement['lignes'] as $ligne)
                    <tr>
                        <td>
                            {{ $ligne['rang'] }}
                            @if ($ligne['ex_aequo'])
                                <small>(ex æquo)</small>
                            @endif
                        </td>
                        <td>{{ $ligne['name'] }}</td>
                        <td>{{ $ligne['total'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="vide">Réservations confirmées qui commencent dans la période choisie ci-dessus.</p>
@endif