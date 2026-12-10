-- départs avec itinéraire et véhicule
SELECT 
    d.id_depart as depart ,
    i.id_itineraire as itineraire,
    l1.libelle as lieu_depart ,
    l2.libelle as lieu_arriver , 
    d.date_depart as date_depart,
    v.libelle as vehicule 
FROM depart d
JOIN itineraire i 
ON i.id_itineraire = d.id_itineraire
JOIN vehicule v 
ON v.id_vehicule = d.id_vehicule
JOIN lieu l1
    ON i.id_lieu_depart = l1.id_lieu
JOIN lieu l2 
    ON i.id_lieu_arrivee = l2.id_lieu;
