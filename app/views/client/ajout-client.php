<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout client </title>
</head>
<body>
    <form action="/ajouter" method="post">
        <label for="Nom">Nom : </label>
        <input type="text" name="nom" id="nom" required>
        <label for="telephone">Telephone : </label>
        <input type="text" name="telephone" id="telephone" required>
        <input type="submit" value="Valider">
    </form>
</body>
</html>