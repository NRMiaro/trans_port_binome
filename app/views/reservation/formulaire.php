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

    
    <form action="/reservation/ajouter" method="POST">
        
        <input type="hidden" name="id_depart" value="<?= $dep['id_depart'] ?>">
        
        <label for="nombre_places">Nombre de places :</label>
        <input type="number" name="nombre_places" id="nombre_places" min="1" max="<?= $dep['places_restantes'] ?>"
        required>
        
        <label for="recherche">Rechercher un client : </label>
        <search><input type="search" id="recherche" placeholder="Nom ou téléphone"></search>
        <div id="resultat"></div>
        
        <label for="id_client">Client :</label>
        <select name="id_client" id="id_client" required>
            <option value="">Choisir un client</option>
            
            <?php foreach ($client as $c): ?>
                <option value="<?= $c['id_client'] ?>">
                    <?= htmlspecialchars($c['nom']) ?>
                </option>
                <?php endforeach; ?>
                
            </select>
            
            <button type="submit">Réserver</button>
            
        </form>
        
        
        <script src="/js/recherche-client.js"></script>
</body>

</html>