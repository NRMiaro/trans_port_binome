CREATE view v_lieux_itineraire as
SELECT i.id_itineraire as id_itineraire, l1.libelle as lieu_depart, l2.libelle as lieu_arrivee FROM itineraire i 
JOIN lieu l1
ON i.id_lieu_depart = l1.id_lieu
JOIN lieu l2 
ON i.id_lieu_arrivee = l2.id_lieu;

CREATE VIEW v_depart as 
SELECT i.id_itineraire as id_itineraire , l1.libelle as lieu_depart, l2.libelle as lieu_arrivee , d.date_depart ,d.id_depart
FROM depart d
JOIN itineraire i 
    ON d.id_itineraire = i.id_itineraire
JOIN lieu l1
    ON i.id_lieu_depart = l1.id_lieu
JOIN lieu l2 
    ON i.id_lieu_arrivee = l2.id_lieu;

-- Pour voir le nombre de place restante par itineraire
CREATE VIEW v_place_restante_par_itineraire AS
SELECT
    i.id_itineraire,
    ld.libelle AS lieu_depart,
    la.libelle AS lieu_arrivee,

    SUM(v.nombre_place) AS capacite_totale,

    COALESCE(SUM(r.nombre_places), 0) AS places_reservees,

    SUM(v.nombre_place) - COALESCE(SUM(r.nombre_places), 0)
        AS places_restantes

FROM itineraire i

JOIN lieu ld
    ON i.id_lieu_depart = ld.id_lieu

JOIN lieu la
    ON i.id_lieu_arrivee = la.id_lieu

JOIN depart d
    ON i.id_itineraire = d.id_itineraire

JOIN vehicule v
    ON d.id_vehicule = v.id_vehicule

LEFT JOIN reservation r
    ON d.id_depart = r.id_depart

GROUP BY i.id_itineraire;


-- Pour voir le nombre de place restante par depart 
CREATE VIEW v_nombre_place_restante_par_depart AS
SELECT
    d.id_depart,
    ld.libelle AS lieu_depart,
    la.libelle AS lieu_arrivee,

    v.libelle AS vehicule,
    v.nombre_place AS capacite,

    COALESCE(SUM(r.nombre_places), 0) AS places_reservees,

    v.nombre_place - COALESCE(SUM(r.nombre_places), 0)
        AS places_restantes,

    d.date_depart

FROM depart d

JOIN vehicule v
    ON d.id_vehicule = v.id_vehicule

JOIN itineraire i
    ON d.id_itineraire = i.id_itineraire

JOIN lieu ld
    ON i.id_lieu_depart = ld.id_lieu

JOIN lieu la
    ON i.id_lieu_arrivee = la.id_lieu

LEFT JOIN reservation r
    ON d.id_depart = r.id_depart

GROUP BY d.id_depart;

-- Detail d'un depart
CREATE VIEW v_detail_depart AS
SELECT
    d.id_depart,
    ld.libelle as lieu_depart,
    la.libelle AS lieu_arriver,
    v.libelle AS vehicule,
    DATE(d.date_depart) AS date_depart,
    TIME(d.date_depart) AS heure_depart,
    v.nombre_place AS capacite,
    COALESCE(SUM(r.nombre_places), 0) AS places_reservees,
    v.nombre_place - COALESCE(SUM(r.nombre_places), 0)
        AS places_restantes

FROM depart d

JOIN vehicule v
    ON d.id_vehicule = v.id_vehicule

JOIN itineraire i
    ON d.id_itineraire = i.id_itineraire

JOIN lieu ld
    ON i.id_lieu_depart = ld.id_lieu

JOIN lieu la
    ON i.id_lieu_arrivee = la.id_lieu

LEFT JOIN reservation r
    ON d.id_depart = r.id_depart

WHERE d.date_depart >= datetime('now')

GROUP BY d.id_depart

HAVING places_restantes > 0

ORDER BY d.date_depart ASC;