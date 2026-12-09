<?php
$pageTitle = 'Détail du départ';
require __DIR__ . '/includes/header.php';
?>

<div class="detail-page">
    <a href="depart.php" class="back-to-list">
        <span aria-hidden="true">←</span> Retour à la liste des départs
    </a>

    <div class="departure-heading">
        <div class="departure-meta">
            <span class="departure-id">#DEP-014</span>
            <span class="departure-status"><span class="status-dot"></span> Presque complet</span>
        </div>

        <h1>Antananarivo <span class="route-arrow">→</span> Toamasina</h1>
        <p class="departure-date">Départ prévu le <strong>08/12/2026</strong><span class="date-separator">·</span><strong>06:30</strong></p>
    </div>

    <section class="departure-summary" aria-label="Informations du départ">
        <article class="info-card">
            <div class="info-card-heading">
                <h2>Itinéraire &amp; Tarif</h2>
                <span class="card-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M7 4v5a3 3 0 0 0 3 3h4a3 3 0 0 1 3 3v5M7 4H5v4h4V4H7Zm10 12h-2v4h4v-4h-2Z"></path></svg>
                </span>
            </div>
            <div class="info-row"><span>Lieu de départ</span><strong>Antananarivo</strong></div>
            <div class="info-row"><span>Lieu d'arrivée</span><strong>Toamasina</strong></div>
            <div class="info-row info-row-separated"><span>Prix unitaire actif</span><strong class="price">45 000 Ar</strong></div>
            <div class="info-row"><span>Date d'application</span><strong class="mono">01/11/2026</strong></div>
        </article>

        <article class="info-card">
            <div class="info-card-heading">
                <h2>Véhicule affecté</h2>
                <span class="card-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M5 17V7.5A2.5 2.5 0 0 1 7.5 5h9A2.5 2.5 0 0 1 19 7.5V17H5Zm0 0v2h3v-2m8 0v2h3v-2M8 9h8m-8 4h2m4 0h2"></path></svg>
                </span>
            </div>
            <div class="info-row"><span>Libellé</span><strong>Mercedes Sprinter</strong></div>
            <div class="info-row"><span>Identifiant</span><strong class="mono">#VEH-04</strong></div>
            <div class="info-row info-row-separated"><span>Capacité totale</span><strong class="mono">18 places</strong></div>
        </article>

        <article class="info-card occupancy-card">
            <div class="info-card-heading">
                <h2>Occupation</h2>
                <span class="card-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M8 5h8v6H8zM6 11h12v5H6zM9 16v3m6-3v3"></path></svg>
                </span>
            </div>
            <div class="occupancy-numbers">
                <strong>14 / 18 places</strong>
                <span>4 restantes</span>
            </div>
            <div class="progress-track" role="progressbar" aria-label="Occupation du véhicule" aria-valuemin="0" aria-valuemax="18" aria-valuenow="14">
                <span class="progress-value"></span>
            </div>
            <div class="info-row info-row-separated"><span>Recette estimée</span><strong class="mono">630 000 Ar</strong></div>
        </article>
    </section>

    <section class="reservations-section">
        <div class="reservations-heading">
            <h2>Réservations enregistrées</h2>
            <span class="reservation-count">5</span>
        </div>

        <div class="reservations-table-wrap">
            <table class="reservations-table">
                <thead>
                    <tr>
                        <th>ID réservation</th>
                        <th>Date de réservation</th>
                        <th>Nombre de places</th>
                        <th class="text-right">Montant</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="mono table-id">#RES-101</td><td class="mono">06/12/2026 · 14:20</td><td>3 places</td><td class="mono text-right">135 000 Ar</td></tr>
                    <tr><td class="mono table-id">#RES-102</td><td class="mono">06/12/2026 · 16:45</td><td>2 places</td><td class="mono text-right">90 000 Ar</td></tr>
                    <tr><td class="mono table-id">#RES-103</td><td class="mono">07/12/2026 · 08:15</td><td>4 places</td><td class="mono text-right">180 000 Ar</td></tr>
                    <tr><td class="mono table-id">#RES-104</td><td class="mono">07/12/2026 · 10:05</td><td>2 places</td><td class="mono text-right">90 000 Ar</td></tr>
                    <tr><td class="mono table-id">#RES-105</td><td class="mono">07/12/2026 · 15:30</td><td>3 places</td><td class="mono text-right">135 000 Ar</td></tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2">Total des réservations</td>
                        <td>14 places</td>
                        <td class="mono text-right total-price">630 000 Ar</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
