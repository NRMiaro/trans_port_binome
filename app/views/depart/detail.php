<?php
    $detail = $liste;
    $prix_unitaire = $prix;
    // var_dump($detail);
    var_dump($prix_unitaire);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail de depart</title>
</head>2
<body>
    <h1>Depart numero <?= $detail['id_depart'] ?></h1>
    <p>Trajet de :  <?= $detail['lieu_depart'] ?> a <?= $detail['lieu_arriver'] ?></p>
    <p>Vehicule : <?= $detail['vehicule'] ?></p>
    <p>Categorie : <?= $detail['categorie'] ?></p>
    <p>Prix : <?= $prix_unitaire !== false ? $prix_unitaire['prix_unitaire']: 'prix indisponnible'  ?> Ar </p>
    <a href="/">retour</a>
</body>
</html>