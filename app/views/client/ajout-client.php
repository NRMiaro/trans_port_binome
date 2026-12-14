<?php

$pageTitle = 'Nouveau client';
$erreur = is_array($erreur ?? null) ? $erreur : [];
$valeurNom = (string) ($nom ?? '');
$valeurTelephone = (string) ($telephone ?? '');
$valeurEmail = (string) ($email ?? '');

require __DIR__ . '/../includes/header.php';

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <h1>Nouveau client</h1>
            <p class="gb-subtitle">
                Enregistrez un nouveau voyageur avec son nom complet, son téléphone et son email.
            </p>
        </div>

        <a href="/gestion/clients" class="gb-btn gb-btn-secondary">
            Retour à la liste des clients
        </a>
    </div>

    <section class="gb-card gb-form-card">

        <?php if (!empty($erreur)): ?>
            <div class="gb-alert gb-alert-error" role="alert">
                Veuillez vérifier les champs obligatoires du formulaire.
            </div>
        <?php endif; ?>

        <form action="/clients" method="post" class="gb-form">

            <div class="gb-form-group">
                <label for="nom" class="gb-label">Nom complet</label>
                <input
                    type="text"
                    name="nom"
                    id="nom"
                    class="gb-input"
                    value="<?= htmlspecialchars($valeurNom) ?>"
                    maxlength="50"
                    placeholder="Ex. Rakoto Jean"
                    required
                >
                <?php if (!empty($erreur['nom'])): ?>
                    <span class="gb-field-error"><?= htmlspecialchars((string) $erreur['nom']) ?></span>
                <?php endif; ?>
            </div>

            <div class="gb-form-group">
                <label for="telephone" class="gb-label">Téléphone</label>
                <input
                    type="tel"
                    name="telephone"
                    id="telephone"
                    class="gb-input"
                    value="<?= htmlspecialchars($valeurTelephone) ?>"
                    maxlength="20"
                    placeholder="Ex. 034 12 345 67"
                    required
                >
                <?php if (!empty($erreur['telephone'])): ?>
                    <span class="gb-field-error"><?= htmlspecialchars((string) $erreur['telephone']) ?></span>
                <?php endif; ?>
            </div>

            <div class="gb-form-group">
                <label for="email" class="gb-label">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="gb-input"
                    value="<?= htmlspecialchars($valeurEmail) ?>"
                    maxlength="100"
                    placeholder="Ex. rakoto.jean@exemple.mg"
                    required
                >
                <?php if (!empty($erreur['email'])): ?>
                    <span class="gb-field-error"><?= htmlspecialchars((string) $erreur['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="gb-form-actions">
                <a href="/gestion/clients" class="gb-btn gb-btn-secondary">Annuler</a>
                <button type="submit" class="gb-btn gb-btn-primary">Valider</button>
            </div>

        </form>

    </section>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>