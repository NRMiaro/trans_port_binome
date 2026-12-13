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
                <th>Depart</th>
                <th>Itineraire</th>
                <th>vehicule</th>
                <th>categorie</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($liste_depart as $depart) { ?>
                <tr>
                    <td>Depart n <?= $depart['id_depart'] ?>    </td>
                    <td>   <?= $depart['id_itineraire'] ?> </td>
                    <td><?= $depart['id_vehicule'] ?> </td>
                    <td><?= $depart['id_categorie'] ?></td>
                    <td><?= $depart['date_depart'] ?></td>
                    <td><a href="/depart/detail/<?= $depart['id_depart'] ?>" >Voir Detail</a></td>
                    <td><a href="/depart/modification/<?= $depart['id_depart'] ?>" >Modifier</a></td>
                </tr>
            <?php } ?>

        </tbody>
    </table>

</body>

</html>