<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Confirmation réservation</title>
</head>

<body>

    <h1>Réservation effectuée !</h1>

    <p>Votre réservation a été enregistrée.</p>

    <p>
        Numéro de réservation :
        <?= (int) $id_reservation ?>
    </p>

    <a href="/">Retour à l'accueil</a>

</body>
</html>