<?php
$liste_itineraire = $itineraire;
$liste_vehicule = $vehicule;
$liste_categorie = $categorie;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout de depart</title>
</head>

<body>

    <h1>Page d'ajout de depart</h1>

    <form action="/ajout/depart" method="POST">

        <!-- ITINERAIRE -->
        <div>
            <label for="itineraire">Itineraire :</label>

            <select name="id_itineraire" id="itineraire" required>
                <option value="">-- Choisir un itineraire --</option>

                <?php foreach ($liste_itineraire as $trajet): ?>
                    <option value="<?= htmlspecialchars($trajet['id_itineraire']) ?>">
                        <?= htmlspecialchars($trajet['lieu_depart']) ?>
                        →
                        <?= htmlspecialchars($trajet['lieu_arrivee']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <br>

        <!-- VEHICULE -->
        <div>
            <label for="vehicule">Vehicule :</label>

            <select name="id_vehicule" id="vehicule" required>
                <option value="">-- Choisir un vehicule --</option>

                <?php foreach ($liste_vehicule as $v): ?>
                    <option value="<?= htmlspecialchars($v['id_vehicule']) ?>">
                        <?= htmlspecialchars($v['libelle']) ?>
                        (<?= htmlspecialchars($v['nombre_place']) ?> places)
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <br>

        <!-- CATEGORIE -->
        <div>
            <label for="categorie">Catégorie :</label>

            <select name="id_categorie" id="categorie" required>
                <option value="">-- Choisir une catégorie --</option>

                <?php foreach ($liste_categorie as $c): ?>
                    <option value="<?= htmlspecialchars($c['id_categorie']) ?>">
                        <?= htmlspecialchars($c['libelle']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <br>

        <!-- DATE ET HEURE -->
        <div>
            <label for="date_depart">Date et heure du depart :</label>

            <input
                type="datetime-local"
                name="date_depart"
                id="date_depart"
                required
            >
        </div>

        <br>

        <button type="submit">Ajouter le depart</button>

    </form>

</body>
</html>