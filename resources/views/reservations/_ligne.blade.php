@php
    $debut = new DateTimeImmutable($r['starts_at']);
    $fin   = new DateTimeImmutable($r['ends_at']);
    $etat  = mb_strtolower((string) $r['etat']);
    $classe = match (true) {
        str_contains($etat, 'annul') => 'etat-annulee',
        str_contains($etat, 'cours') => 'etat-en-cours',
        str_contains($etat, 'venir') => 'etat-a-venir',
        default                      => 'etat-passee',
    };
@endphp
<tr>
    <td>{{ $r['salle'] }}</td>
    <td>{{ $debut->format('d/m/Y') }}</td>
    <td>{{ $debut->format('H:i') }} - {{ $fin->format('H:i') }}</td>
    <td><span class="badge {{ $classe }}">{{ $r['etat'] }}</span></td>
    <td>
        @if ($r['annulable'])
            <form method="post" action="{{ url('/annuler-reservation') }}">
                @csrf
                <input type="hidden" name="id" value="{{ (int) $r['id'] }}">
                <button type="submit" class="bouton-danger">Annuler</button>
            </form>
        @endif
    </td>
</tr>