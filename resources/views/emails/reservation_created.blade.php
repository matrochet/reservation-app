<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Confirmation de réservation</title>
</head>

<body>
    <h2>Votre réservation est enregistrée</h2>
    <p><strong>Ressource :</strong> {{ $resource->name ?? 'Ressource' }}</p>
    <p><strong>Début :</strong> {{ \Carbon\Carbon::parse($reservation->starts_at)->format('d/m/Y H:i') }}</p>
    <p><strong>Fin :</strong> {{ \Carbon\Carbon::parse($reservation->ends_at)->format('d/m/Y H:i') }}</p>
    <p><strong>Nom :</strong> {{ $reservation->name }}</p>
    <p><strong>Email :</strong> {{ $reservation->email }}</p>
    @if($reservation->notes)
    <p><strong>Notes :</strong> {{ $reservation->notes }}</p>
    @endif
    <p>Merci pour votre confiance.</p>
</body>

</html>