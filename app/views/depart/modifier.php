<?php

$depart = is_array($depart ?? null) ? $depart : [];
$idDepart = (int) ($depart['id_depart'] ?? 0);

$pageTitle = 'Modifier le départ #DEP-' . $idDepart;
$liste_itineraire = is_array($itineraire ?? null) ? $itineraire : [];
$liste_vehicule   = is_array($vehicule ?? null) ? $vehicule : [];
$liste_categorie  = is_array($categorie ?? null) ? $categorie : [];

// Format compatible avec datetime-local
$timestampDepart = !empty($depart['date_depart']) ? strtotime((string) $depart['date_depart']) : false;
$date_depart = $timestampDepart !== false ? date('Y-m-d\TH:i', $timestampDepart) : '';
$min_datetime = date('Y-m-d\TH:i');

require __DIR__ . '/../includes/header.php';

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <h1>Modifier un départ</h1>
            <p class="gb-subtitle">
                Mise à jour du trajet, du véhicule, de la catégorie ou de l'horaire pour
                <span class="gb-mono gb-strong">#DEP-<?= $idDepart ?></span>.
            </p>
        </div>
        <a href="/depart" class="gb-btn gb-btn-secondary">
            Retour aux départs
        </a>
    </div>

    <section class="gb-card gb-form-card">

        <form action="/depart/modifier/<?= $idDepart ?>" method="POST" class="gb-form">

            <!-- ITINÉRAIRE -->
            <div class="gb-form-group">
                <label for="itineraire" class="gb-label">Itinéraire</label>
                <select name="id_itineraire" id="itineraire" class="gb-select" required>
                    <?php foreach ($liste_itineraire as $trajet): ?>
                        <?php
                            $idIti = (int) ($trajet['id_itineraire'] ?? 0);
                            $selectedIti = ((int) ($depart['id_itineraire'] ?? 0) === $idIti) ? 'selected' : '';
                            $lieuDepart = (string) ($trajet['lieu_depart'] ?? '');
                            $lieuArrivee = (string) ($trajet['lieu_arrivee'] ?? '');
                        ?>
                        <option value="<?= htmlspecialchars((string) $idIti) ?>" <?= $selectedIti ?>>
                            <?= htmlspecialchars($lieuDepart) ?> → <?= htmlspecialchars($lieuArrivee) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- VÉHICULE -->
            <div class="gb-form-group">
                <label for="vehicule" class="gb-label">Véhicule</label>
                <select name="id_vehicule" id="vehicule" class="gb-select" required>
                    <?php foreach ($liste_vehicule as $v): ?>
                        <?php
                            $idVeh = (int) ($v['id_vehicule'] ?? 0);
                            $selectedVeh = ((int) ($depart['id_vehicule'] ?? 0) === $idVeh) ? 'selected' : '';
                            $libVeh = (string) ($v['libelle'] ?? '');
                            $nbPl = (string) ($v['nombre_place'] ?? '');
                        ?>
                        <option value="<?= htmlspecialchars((string) $idVeh) ?>" <?= $selectedVeh ?>>
                            <?= htmlspecialchars($libVeh) ?> (<?= htmlspecialchars($nbPl) ?> places)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- CATÉGORIE -->
            <div class="gb-form-group">
                <label for="categorie" class="gb-label">Catégorie</label>
                <select name="id_categorie" id="categorie" class="gb-select" required>
                    <?php foreach ($liste_categorie as $c): ?>
                        <?php
                            $idCat = (int) ($c['id_categorie'] ?? 0);
                            $selectedCat = ((int) ($depart['id_categorie'] ?? 0) === $idCat) ? 'selected' : '';
                            $libCat = (string) ($c['libelle'] ?? '');
                        ?>
                        <option value="<?= htmlspecialchars((string) $idCat) ?>" <?= $selectedCat ?>>
                            <?= htmlspecialchars($libCat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- DATE ET HEURE -->
            <div class="gb-form-group">
                <label for="date_depart" class="gb-label">Date et heure</label>
                <input
                    type="datetime-local"
                    name="date_depart"
                    id="date_depart"
                    class="gb-input"
                    value="<?= htmlspecialchars($date_depart) ?>"
                    min="<?= htmlspecialchars($min_datetime) ?>"
                    required
                >
            </div>

            <div class="gb-form-actions">
                <a href="/depart" class="gb-btn gb-btn-secondary">Annuler</a>
                <button type="submit" class="gb-btn gb-btn-primary">Enregistrer les modifications</button>
            </div>

        </form>

    </section>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>