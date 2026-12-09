CREATE view v_lieux_itineraire as
SELECT i.id_itineraire as id_itineraire, l1.libelle as lieu_depart, l2.libelle as lieu_arrivee FROM itineraire i 
JOIN lieu l1
ON i.id_lieu_depart = l1.id_lieu
JOIN lieu l2 
ON i.id_lieu_arrivee = l2.id_lieu;

CREATE VIEW v_itineraire_depart as 
SELECT i.id_itineraire as id_itineraire , l1.libelle as lieu_depart, l2.libelle as lieu_arrivee , d.date_depart 
FROM depart d
JOIN itineraire i 
    ON d.id_itineraire = i.id_itineraire
JOIN lieu l1
    ON i.id_lieu_depart = l1.id_lieu
JOIN lieu l2 
    ON i.id_lieu_arrivee = l2.id_lieu;