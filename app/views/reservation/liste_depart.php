<?php

$pageTitle = 'Départs disponibles';
$liste_depart = is_array($liste ?? null) ? $liste : [];

require __DIR__ . '/../includes/header.php';

$formaterDateHeure = static function (?string $dateStr): array {
    if (!$dateStr) {
        return ['date' => '—', 'heure' => '—'];
    }
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return ['date' => $dateStr, 'heure' => '—'];
    }
    return [
        'date'  => date('d/m/Y', $ts),
        'heure' => date('H:i', $ts),
    ];
};

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <h1>Départs disponibles</h1>
            <p class="gb-subtitle">
                Choisissez un départ pour procéder à la réservation des places.
            </p>
        </div>
        <a href="/reservation" class="gb-btn gb-btn-secondary">
            Changer d'itinéraire
        </a>
    </div>

    <section class="gb-card">
        <div class="gb-table-wrap">
            <table class="gb-table">
                <thead>
                    <tr>
                        <th>Départ</th>
                        <th>Trajet</th>
                        <th>Catégorie</th>
                        <th>Date &amp; heure</th>
                        <th class="gb-text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($liste_depart)): ?>
                        <tr>
                            <td colspan="5" class="gb-empty-cell">
                                Aucun départ programmé pour cet itinéraire.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($liste_depart as $depart): ?>
                            <?php
                                $idDepart = (int) ($depart['id_depart'] ?? 0);
                                $lieuDepart = (string) ($depart['lieu_depart'] ?? '');
                                $lieuArrivee = (string) ($depart['lieu_arrivee'] ?? ($depart['lieu_arriver'] ?? ''));
                                $categorie = (string) ($depart['categorie'] ?? '');
                                $dt = $formaterDateHeure($depart['date_depart'] ?? null);
                            ?>
                            <tr>
                                <td>
                                    <span class="gb-mono gb-strong">#DEP-<?= $idDepart ?></span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($lieuDepart) ?> → <?= htmlspecialchars($lieuArrivee) ?></strong>
                                </td>
                                <td>
                                    <span class="gb-badge gb-badge-open">
                                        <?= htmlspecialchars($categorie) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="gb-mono"><?= htmlspecialchars($dt['date']) ?></span>
                                    <span class="gb-mono gb-strong">· <?= htmlspecialchars($dt['heure']) ?></span>
                                </td>
                                <td class="gb-text-right">
                                    <a
                                        href="/reservation/depart/<?= $idDepart ?>"
                                        class="gb-btn gb-btn-primary gb-btn-sm"
                                    >
                                        Réserver
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="gb-table-footer gb-muted">
            <span><?= count($liste_depart) ?> départ(s)</span>
            <span>Horaires au format 24h</span>
        </div>
    </section>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>