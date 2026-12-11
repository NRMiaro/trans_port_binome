<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>
    <h1>Page de connexion</h1>
    <form action="/login" method="post">
        <label for="nom">Pseudo :</label>
        <input type="text" name="nom" id="nom">
        <label for="mdp">Mots de passe :</label>
        <input type="password" name="mdp" id="mdp">
        <input type="submit" value="Connexion">
    </form>
    <a href="/accueil">Visiter</a>

</body>
</html>