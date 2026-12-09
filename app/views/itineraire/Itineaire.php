<?php
$liste_itineraire = $itineraire;
var_dump($liste_itineraire);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Itineraire</title>
</head>
<body>
    <h1>Liste des itineraire</h1>
    <?php    foreach($liste_itineraire as $itineraire){ ?>
        <p><a href="detail/itineraire/id=<?=$itineraire['id_itineraire'] ?>"><?= $itineraire['lieu_depart'] ?> -><?= $itineraire['lieu_arrivee'] ?> </a></p>
    <?php } ?>

</body>
</html>