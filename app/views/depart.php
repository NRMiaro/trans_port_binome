<?php
$pageTitle = 'Liste des départs';
require __DIR__ . '/includes/header.php';

/*
 * Données statiques de démonstration.
 * Tu pourras remplacer ce tableau par les résultats de ta base SQLite.
 */
$departs = [
    [
        'id' => 'DEP-014',
        'date' => '08/12/2026',
        'heure' => '06:30',
        'depart' => 'Antananarivo',
        'arrivee' => 'Toamasina',
        'vehicule' => 'Mercedes Sprinter (18 places)',
        'tarif' => '45 000 Ar',
        'places' => 14,
        'capacite' => 18,
        'statut' => 'Presque complet',
        'statut_class' => 'almost'
    ],
    [
        'id' => 'DEP-015',
        'date' => '08/12/2026',
        'heure' => '07:00',
        'depart' => 'Antananarivo',
        'arrivee' => 'Antsirabe',
        'vehicule' => 'Toyota Hiace (15 places)',
        'tarif' => '20 000 Ar',
        'places' => 6,
        'capacite' => 15,
        'statut' => 'Disponible',
        'statut_class' => 'available'
    ],
    [
        'id' => 'DEP-016',
        'date' => '08/12/2026',
        'heure' => '08:00',
        'depart' => 'Antananarivo',
        'arrivee' => 'Mahajanga',
        'vehicule' => 'Mercedes Sprinter VIP (16 places)',
        'tarif' => '65 000 Ar',
        'places' => 16,
        'capacite' => 16,
        'statut' => 'Complet',
        'statut_class' => 'full'
    ],
    [
        'id' => 'DEP-017',
        'date' => '08/12/2026',
        'heure' => '09:30',
        'depart' => 'Antananarivo',
        'arrivee' => 'Fianarantsoa',
        'vehicule' => 'Mazda Bongo (14 places)',
        'tarif' => '40 000 Ar',
        'places' => 8,
        'capacite' => 14,
        'statut' => 'Disponible',
        'statut_class' => 'available'
    ],
    [
        'id' => 'DEP-018',
        'date' => '08/12/2026',
        'heure' => '11:00',
        'depart' => 'Antananarivo',
        'arrivee' => 'Antsirabe',
        'vehicule' => 'Toyota Hiace (15 places)',
        'tarif' => '20 000 Ar',
        'places' => 12,
        'capacite' => 15,
        'statut' => 'Presque complet',
        'statut_class' => 'almost'
    ],
    [
        'id' => 'DEP-019',
        'date' => '08/12/2026',
        'heure' => '13:30',
        'depart' => 'Antananarivo',
        'arrivee' => 'Toamasina',
        'vehicule' => 'Mercedes Sprinter (18 places)',
        'tarif' => '45 000 Ar',
        'places' => 5,
        'capacite' => 18,
        'statut' => 'Disponible',
        'statut_class' => 'available'
    ],
];
?>

<section class="depart-list-page">
    <div class="page-title-block">
        <h1>Liste des départs</h1>
        <p>Suivi des départs programmés, tarifs unitaires actifs et places disponibles par véhicule.</p>
    </div>

    <section class="depart-panel">
        <form class="depart-toolbar" method="get" action="depart.php">
            <label class="depart-search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"></circle><path d="m16 16 4.5 4.5"></path></svg>
                <input type="search" name="q" placeholder="Rechercher un lieu, véhicule ou #DEP..." aria-label="Rechercher un départ">
            </label>

            <div class="depart-filters">
                <select name="itineraire" aria-label="Filtrer par itinéraire">
                    <option value="">Tous les itinéraires</option>
                    <option>Antananarivo → Toamasina</option>
                    <option>Antananarivo → Antsirabe</option>
                    <option>Antananarivo → Mahajanga</option>
                    <option>Antananarivo → Fianarantsoa</option>
                </select>
                <select name="disponibilite" aria-label="Filtrer par disponibilité">
                    <option value="">Toutes disponibilités</option>
                    <option>Disponible</option>
                    <option>Presque complet</option>
                    <option>Complet</option>
                </select>
            </div>
        </form>

        <div class="depart-table-wrap">
            <table class="depart-table">
                <thead>
                    <tr>
                        <th>Départ</th>
                        <th>Itinéraire</th>
                        <th>Véhicule</th>
                        <th>Tarif unitaire</th>
                        <th>Places</th>
                        <th class="action-column">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($departs as $depart): ?>
                    <tr>
                        <td class="departure-cell">
                            <strong class="departure-code">#<?= htmlspecialchars($depart['id']) ?></strong>
                            <span><?= htmlspecialchars($depart['date']) ?> · <?= htmlspecialchars($depart['heure']) ?></span>
                        </td>
                        <td class="route-cell">
                            <strong><?= htmlspecialchars($depart['depart']) ?> <span>→</span> <?= htmlspecialchars($depart['arrivee']) ?></strong>
                        </td>
                        <td class="vehicle-cell"><?= htmlspecialchars($depart['vehicule']) ?></td>
                        <td class="fare-cell"><?= htmlspecialchars($depart['tarif']) ?></td>
                        <td class="seats-cell">
                            <span class="seat-number"><?= $depart['places'] ?> / <?= $depart['capacite'] ?></span>
                            <span class="availability <?= htmlspecialchars($depart['statut_class']) ?>">
                                <i></i><?= htmlspecialchars($depart['statut']) ?>
                            </span>
                        </td>
                        <td class="action-column">
                            <a class="detail-button" href="detail-depart.php">Voir le détail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="depart-pagination">
            <span>Affichage 1–6 sur 18 départs</span>
            <nav class="pagination-controls" aria-label="Pagination">
                <button class="pagination-prev" type="button" disabled>‹ <span>Précédent</span></button>
                <button class="page-number current" type="button">1</button>
                <button class="page-number" type="button">2</button>
                <button class="page-number" type="button">3</button>
                <button class="pagination-next" type="button"><span>Suivant</span> ›</button>
            </nav>
        </div>
    </section>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
