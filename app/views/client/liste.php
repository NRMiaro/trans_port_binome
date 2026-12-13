<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des clients</title>
</head>

<body>
    <h1>Liste des clients</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom complet</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($clients as $c): ?>
                <tr>
                    <td><?= (int) $c['id_client'] ?></td>
                    <td><?= htmlspecialchars($c['nom']) ?></td>
                    <td>
                        <a href="/gestion/clients/<?= (int) $c['id_client'] ?>">
                            Voir plus
                        </a>

                        <a href="/gestion/clients/update/<?= (int) $c['id_client'] ?>">
                            Modifier
                        </a>

                        <form
                            action="/gestion/clients/delete/<?= (int) $c['id_client'] ?>"
                            method="POST"
                            class="form-delete-client">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <script src="/js/clients.js" defer></script>
</body>

</html>