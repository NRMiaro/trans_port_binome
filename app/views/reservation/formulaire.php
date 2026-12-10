<?php
$dep = $depart;
$client = $liste;
var_dump($client);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de reservation</title>
</head>

<body>
    <h1>Formulaire de reservation</h1>
    <h2>Trajet :<?= $dep['lieu_depart'] ?> -> <?= $dep['lieu_arriver'] ?></h2>
    <h3>Vehicule :<?= $dep['vehicule'] ?> </h3>
    <p>Date :<?= $dep['date_depart'] ?> </p>
    <p>Heure :<?= $dep['heure_depart'] ?> </p>
    <p>Place restante :<?= $dep['places_restantes'] ?> </p>
    <form action="/reservation/ajouter" method="post">
        <input type="hidden" name="id_depart" value="<?= $dep['id_depart'] ?>">
        <label for="nombre">Nombre de place</label>
        <input type="number" name="nombre" id="nombre" required>

        <search><input type="search" name="recherche" id="recherche" placeholder="Rechercher un client"></search>

        <label for="client">Client :</label>
        <select name="client" id="client">
            <?php foreach ($client as $c) { ?>
                <option value="<?= $c['id_client'] ?>"><?= $c['nom'] ?></option>
            <?php } ?>
        </select>

        <label for="nouveau">Nouveau client ?</label>
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" required>
        <label for="telephone">Telephone :</label>
        <input type="text" name="telephone" id="telephone" required>
    </form>
</body>

</html>