<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un client</title>
</head>
<body>

    <h1>Modifier un client</h1>

    <?php if ($client): ?>

        <form action="/gestion/clients/update/<?= (int) $client['id_client'] ?>" method="POST">

            <div>
                <label for="nom">Nom :</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="<?= htmlspecialchars($client['nom']) ?>"
                    maxlength="50"
                    required
                >
            </div>

            <div>
                <label for="telephone">Téléphone :</label>
                <input
                    type="tel"
                    id="telephone"
                    name="telephone"
                    value="<?= htmlspecialchars($client['telephone']) ?>"
                    maxlength="20"
                    required
                >
            </div>

            <div>
                <label for="email">Email :</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($client['email']) ?>"
                    maxlength="100"
                    required
                >
            </div>

            <button type="submit">Enregistrer les modifications</button>
            <?php if (isset($success)): ?>
                <span style="color:<?= $success ? 'green' : 'red' ?>">
                    <?= $success ? 'Informations du client modifiees avec succes' : 'Erreur lors de la modification des donnees' ?>
                </span>
            <?php endif; ?>
        </form>

    <?php else: ?>
        <p>Ressource indisponible : client introuvable.</p>
    <?php endif; ?>


    <a href="/gestion/clients">Retour à la liste des clients</a>

</body>
</html>