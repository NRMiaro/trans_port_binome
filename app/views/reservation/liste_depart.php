<?php
$liste_depart = $liste;
var_dump($liste_depart);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste de depart</title>
</head>

<body>
    <h1>Liste de depart </h1>
    <table>
        <thead>
            <tr>
                <th>Trajet</th>
                <th>categorie</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($liste_depart as $depart) { ?>
                <tr>
                    <td><?= $depart['lieu_depart'] ?> a <?= $depart['lieu_arrivee'] ?></td>
                    <td><?= $depart['categorie'] ?></td>
                    <td><?= $depart['date_depart'] ?></td>
                    <td><a href="/reservation/depart/<?= $depart['id_depart'] ?>" >Reserver</a></td>
                </tr>
            <?php } ?>

        </tbody>
    </table>

</body>

</html>