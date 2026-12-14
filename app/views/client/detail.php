<?php

$client = is_array($client ?? null) ? $client : null;
$idClient = $client ? (int) ($client['id_client'] ?? 0) : 0;

$pageTitle = $client ? 'Détail du client #CLT-' . $idClient : 'Client introuvable';
require __DIR__ . '/../includes/header.php';

$createdRaw = (string) ($client['created_at'] ?? '');
$dateAjout = ($createdRaw !== '' && strtotime($createdRaw) !== false)
    ? date('d/m/Y · H:i', strtotime($createdRaw))
    : ($createdRaw !== '' ? $createdRaw : '—');

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <?php if ($client): ?>
                <div class="gb-detail-kicker">
                    <span class="gb-mono gb-strong">#CLT-<?= $idClient ?></span>
                </div>
            <?php endif; ?>
            <h1>Détail du client</h1>
            <p class="gb-subtitle">
                Fiche complète contenant toutes les informations enregistrées pour ce client.
            </p>
        </div>

        <div class="gb-actions-group">
            <a href="/gestion/clients" class="gb-btn gb-btn-secondary">
                Retour à la liste des clients
            </a>
            <?php if ($client): ?>
                <a href="/gestion/clients/update/<?= $idClient ?>" class="gb-btn gb-btn-primary">
                    Modifier les données
                </a>
            <?php endif; ?>
        </div>
    </div>

    <section class="gb-card gb-form-card">
        <?php if ($client): ?>
            <dl class="gb-detail-list">
                <div class="gb-detail-row">
                    <dt>Identifiant</dt>
                    <dd class="gb-mono gb-strong">#CLT-<?= $idClient ?></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Nom complet</dt>
                    <dd><strong><?= htmlspecialchars((string) ($client['nom'] ?? '')) ?></strong></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Téléphone</dt>
                    <dd class="gb-mono"><?= htmlspecialchars((string) ($client['telephone'] ?? '')) ?></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Email</dt>
                    <dd><?= htmlspecialchars((string) ($client['email'] ?? '')) ?></dd>
                </div>
                <div class="gb-detail-row">
                    <dt>Date d'ajout</dt>
                    <dd class="gb-mono"><?= htmlspecialchars($dateAjout) ?></dd>
                </div>
            </dl>
        <?php else: ?>
            <p class="gb-empty-cell">Ressource indisponible : client introuvable.</p>
        <?php endif; ?>
    </section>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>