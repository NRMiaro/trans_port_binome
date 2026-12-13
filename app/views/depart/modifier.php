<?php
$liste_itineraire = $itineraire;
$liste_vehicule = $vehicule;
$liste_categorie = $categorie;

// Format compatible avec datetime-local
$date_depart = date('Y-m-d\TH:i', strtotime($depart['date_depart']));
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modification de départ</title>
</head>

<body>

    <h1>Modifier un départ</h1>

    <form action="/depart/modifier/<?= $depart['id_depart'] ?>" method="POST">

        <!-- ITINERAIRE -->
        <div>
            <label for="itineraire">Itinéraire :</label>

            <select name="id_itineraire" id="itineraire" required>

                <?php foreach ($liste_itineraire as $trajet): ?>

                    <option
                        value="<?= $trajet['id_itineraire'] ?>"
                        <?= $depart['id_itineraire'] == $trajet['id_itineraire'] ? 'selected' : '' ?>>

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
            <label for="vehicule">Véhicule :</label>

            <select name="id_vehicule" id="vehicule" required>

                <?php foreach ($liste_vehicule as $v): ?>

                    <option
                        value="<?= $v['id_vehicule'] ?>"
                        <?= $depart['id_vehicule'] == $v['id_vehicule'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars($v['libelle']) ?>
                        (<?= $v['nombre_place'] ?> places)

                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <br>

        <!-- CATEGORIE -->
        <div>
            <label for="categorie">Catégorie :</label>

            <select name="id_categorie" id="categorie" required>

                <?php foreach ($liste_categorie as $c): ?>

                    <option
                        value="<?= $c['id_categorie'] ?>"
                        <?= $depart['id_categorie'] == $c['id_categorie'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars($c['libelle']) ?>

                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <br>

        <!-- DATE -->
        <div>
            <label for="date_depart">Date et heure :</label>

            <input
                type="datetime-local"
                name="date_depart"
                id="date_depart"
                value="<?= $date_depart ?>"
                min="<?= date('Y-m-d\TH:i') ?>"
                required
            >
        </div>

        <br>

        <button type="submit">Enregistrer les modifications</button>

        <a href="/depart">Annuler</a>

    </form>

</body>
</html>