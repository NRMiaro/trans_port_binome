<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail du client</title>
</head>
<body>

    <h1>Détail du client</h1>
    <?php if ($client): ?>
        <div>
            <p><strong>Identifiant :</strong> <?= htmlspecialchars($client['id_client']) ?></p>
            <p><strong>Nom :</strong> <?= htmlspecialchars($client['nom']) ?></p>
            <p><strong>Téléphone :</strong> <?= htmlspecialchars($client['telephone']) ?></p>
            <p><strong>Email :</strong> <?= htmlspecialchars($client['email']) ?></p>
            <p><strong>Date d'ajout :</strong> <?= htmlspecialchars($client['created_at']) ?></p>
        </div>
    <?php else: ?>
        <p>Ressource indisponible : client introuvable.</p>
    <?php endif; ?>
    <a href="/gestion/clients/update/<?= $client['id_client'] ?>">Modifier les donnees</a>
    <a href="/gestion/clients">Retour à la liste des clients</a>
</body>
</html>