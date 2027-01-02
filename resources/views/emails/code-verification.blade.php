<div style="font-family: Arial, sans-serif; color: #2d2545;">
    <p>Bonjour {{ $nom }},</p>
    <p>Voici votre code pour vérifier votre adresse e-mail :</p>
    <p style="font-size: 32px; font-weight: bold; letter-spacing: 6px;">{{ $code }}</p>
    <p>Ce code est valable {{ $minutes }} minutes.</p>
    <p>Si vous n'avez pas créé de compte, ignorez ce message.</p>
    <p>Cordialement,<br>Réservation de salles</p>
</div>