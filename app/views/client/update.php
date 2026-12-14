<?php

$client = is_array($client ?? null) ? $client : null;
$idClient = $client ? (int) ($client['id_client'] ?? 0) : 0;

$pageTitle = $client ? 'Modifier le client #CLT-' . $idClient : 'Client introuvable';
require __DIR__ . '/../includes/header.php';

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <?php if ($client): ?>
                <div class="gb-detail-kicker">
                    <span class="gb-mono gb-strong">#CLT-<?= $idClient ?></span>
                </div>
            <?php endif; ?>
            <h1>Modifier un client</h1>
            <p class="gb-subtitle">
                Mettez à jour les coordonnées du client puis enregistrez vos modifications.
            </p>
        </div>

        <a href="/gestion/clients" class="gb-btn gb-btn-secondary">
            Retour à la liste des clients
        </a>
    </div>

    <section class="gb-card gb-form-card">
        <?php if ($client): ?>

            <?php if (isset($success)): ?>
                <div class="gb-alert <?= $success ? 'gb-alert-success' : 'gb-alert-error' ?>" role="status">
                    <?= $success
                        ? 'Informations du client modifiées avec succès.'
                        : 'Erreur lors de la modification des données.' ?>
                </div>
            <?php endif; ?>

            <form action="/gestion/clients/update/<?= $idClient ?>" method="POST" class="gb-form">

                <div class="gb-form-group">
                    <label for="nom" class="gb-label">Nom complet</label>
                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        class="gb-input"
                        value="<?= htmlspecialchars((string) ($client['nom'] ?? '')) ?>"
                        maxlength="50"
                        required
                    >
                </div>

                <div class="gb-form-group">
                    <label for="telephone" class="gb-label">Téléphone</label>
                    <input
                        type="tel"
                        id="telephone"
                        name="telephone"
                        class="gb-input"
                        value="<?= htmlspecialchars((string) ($client['telephone'] ?? '')) ?>"
                        maxlength="20"
                        required
                    >
                </div>

                <div class="gb-form-group">
                    <label for="email" class="gb-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="gb-input"
                        value="<?= htmlspecialchars((string) ($client['email'] ?? '')) ?>"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="gb-form-actions">
                    <a href="/gestion/clients" class="gb-btn gb-btn-secondary">Annuler</a>
                    <button type="submit" class="gb-btn gb-btn-primary">
                        Enregistrer les modifications
                    </button>
                </div>

            </form>

        <?php else: ?>
            <p class="gb-empty-cell">Ressource indisponible : client introuvable.</p>
        <?php endif; ?>
    </section>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>