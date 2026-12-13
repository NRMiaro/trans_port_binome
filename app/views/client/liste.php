<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des clients</title>
</head>

<body>
    <h1>Liste des clients</h1>
    <table>
        <thead>
            <tr>
                <td>Nom</td>
                <td>Numero de telephone</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $c): ?>
                <tr>
                    <td><?= $c['nom'] ?></td>
                    <td><?= $c['telephone'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>
</body>

</html>