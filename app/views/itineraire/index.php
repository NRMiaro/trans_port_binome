<?php

echo password_hash('admin', PASSWORD_DEFAULT);
echo '<br>';
echo password_hash('gestionnaire', PASSWORD_DEFAULT);
echo '<br>';
echo password_hash('employe', PASSWORD_DEFAULT);
exit;
$pageTitle = 'Itineraires servis';
require __DIR__ . '/../includes/header.php';

?>

<section class="depart-list-page">

    <div class="page-title-block">
        <h1>Itinéraires proposés</h1>
        <p>
            Découvrez les différentes destinations desservies par
            notre service de transport.
        </p>
    </div>

    <section class="depart-panel">

        <!-- Barre de recherche -->
        <form class="depart-toolbar" method="get" action="itineraires.php">

            <label class="depart-search">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.3"></circle>
                    <path d="m16 16 4.5 4.5"></path>
                </svg>

                <input
                    type="search"
                    name="q"
                    value="<?= htmlspecialchars($recherche) ?>"
                    placeholder="Rechercher une ville ou un identifiant..."
                    aria-label="Rechercher un itinéraire">

            </label>

            <span class="itineraire-total">
                <?= count($itineraires) ?>
                itinéraire(s) trouvé(s)
            </span>

        </form>

        <!-- Tableau des itinéraires -->
        <div class="depart-table-wrap">

            <table class="depart-table">

                <thead>
                    <tr>
                        <th>Identifiant</th>
                        <th>Lieu de départ</th>
                        <th>Lieu d'arrivée</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($itineraires)): ?>

                        <tr>
                            <td colspan="3" class="itineraire-empty">
                                Aucun itinéraire trouvé.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($itineraires as $itineraire): ?>

                            <tr>

                                <td class="departure-cell">
                                    <strong class="departure-code">
                                        #ITI-<?= htmlspecialchars(
                                                    (string) $itineraire['id_itineraire']
                                                ) ?>
                                    </strong>
                                </td>

                                <td class="route-cell">
                                    <strong>
                                        <?= htmlspecialchars(
                                            $itineraire['lieu_depart']
                                        ) ?>
                                    </strong>
                                </td>

                                <td class="route-cell">
                                    <strong>
                                        <?= htmlspecialchars(
                                            $itineraire['lieu_arrivee']
                                        ) ?>
                                    </strong>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="depart-pagination">

            <span>
                <?= count($itineraires) ?> itinéraire(s) affiché(s)
            </span>

        </div>

    </section>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>