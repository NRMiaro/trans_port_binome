<?php

$pageTitle = 'Nouveau départ';
$liste_itineraire = is_array($itineraire ?? null) ? $itineraire : [];
$liste_vehicule   = is_array($vehicule ?? null) ? $vehicule : [];
$liste_categorie  = is_array($categorie ?? null) ? $categorie : [];

require __DIR__ . '/../includes/header.php';

?>

<section class="gb-page">

    <div class="gb-page-header">
        <div>
            <h1>Nouveau départ</h1>
            <p class="gb-subtitle">
                Planifiez un départ en associant un itinéraire, un véhicule, une catégorie et un horaire.
            </p>
        </div>
        <a href="/depart" class="gb-btn gb-btn-secondary">
            Retour aux départs
        </a>
    </div>

    <section class="gb-card gb-form-card">

        <form action="/ajout/depart" method="POST" class="gb-form">

            <!-- ITINÉRAIRE -->
            <div class="gb-form-group">
                <label for="itineraire" class="gb-label">Itinéraire</label>
                <select name="id_itineraire" id="itineraire" class="gb-select" required>
                    <option value="">-- Choisir un itinéraire --</option>
                    <?php foreach ($liste_itineraire as $trajet): ?>
                        <?php
                            $idIti      = (string) ($trajet['id_itineraire'] ?? '');
                            $lieuDepart = (string) ($trajet['lieu_depart'] ?? '');
                            $lieuArrivee = (string) ($trajet['lieu_arrivee'] ?? '');
                        ?>
                        <option value="<?= htmlspecialchars($idIti) ?>">
                            <?= htmlspecialchars($lieuDepart) ?> → <?= htmlspecialchars($lieuArrivee) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- VÉHICULE -->
            <div class="gb-form-group">
                <label for="vehicule" class="gb-label">Véhicule</label>
                <select name="id_vehicule" id="vehicule" class="gb-select" required>
                    <option value="">-- Choisir un véhicule --</option>
                    <?php foreach ($liste_vehicule as $v): ?>
                        <?php
                            $idVeh  = (string) ($v['id_vehicule'] ?? '');
                            $libVeh = (string) ($v['libelle'] ?? '');
                            $nbPl   = (string) ($v['nombre_place'] ?? '');
                        ?>
                        <option value="<?= htmlspecialchars($idVeh) ?>">
                            <?= htmlspecialchars($libVeh) ?> (<?= htmlspecialchars($nbPl) ?> places)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- CATÉGORIE -->
            <div class="gb-form-group">
                <label for="categorie" class="gb-label">Catégorie</label>
                <select name="id_categorie" id="categorie" class="gb-select" required>
                    <option value="">-- Choisir une catégorie --</option>
                    <?php foreach ($liste_categorie as $c): ?>
                        <?php
                            $idCat  = (string) ($c['id_categorie'] ?? '');
                            $libCat = (string) ($c['libelle'] ?? '');
                        ?>
                        <option value="<?= htmlspecialchars($idCat) ?>">
                            <?= htmlspecialchars($libCat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- DATE ET HEURE -->
            <div class="gb-form-group">
                <label for="date_depart" class="gb-label">Date et heure du départ</label>
                <input
                    type="datetime-local"
                    name="date_depart"
                    id="date_depart"
                    class="gb-input"
                    required
                >
            </div>

            <div class="gb-form-actions">
                <a href="/depart" class="gb-btn gb-btn-secondary">Annuler</a>
                <button type="submit" class="gb-btn gb-btn-primary">Ajouter le départ</button>
            </div>

        </form>

    </section>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>