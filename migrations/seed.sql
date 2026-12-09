
INSERT INTO lieu (libelle) VALUES
('Antananarivo'),
('Antsirabe'),
('Toamasina'),
('Mahajanga'),
('Fianarantsoa');


INSERT INTO vehicule (libelle, nombre_place) VALUES
('Sprinter 1', 20),
('Sprinter 2', 20),
('Mercedes', 20);


INSERT INTO itineraire (id_lieu_depart, id_lieu_arrivee) VALUES
(1, 2),  
(1, 3),  
(1, 4);  


INSERT INTO historique_prix_itineraire
(id_itineraire, prix_unitaire, date_application) VALUES
(1, 25000, '2026-01-01 08:00:00'),
(2, 40000, '2026-01-01 08:00:00'),
(3, 50000, '2026-01-01 08:00:00');


INSERT INTO depart
(id_vehicule, id_itineraire, date_depart) VALUES
(1, 1, '2026-12-10 06:00:00'),
(2, 2, '2026-12-10 07:00:00'),
(3, 3, '2026-12-11 05:30:00');


INSERT INTO reservation
(id_depart, nombre_places, date_reservation) VALUES
(1, 2, '2026-12-08 09:00:00'),
(1, 3, '2026-12-08 10:00:00'),
(2, 4, '2026-12-08 11:00:00'),
(2, 2, '2026-12-08 12:00:00'),
(3, 5, '2026-12-08 13:00:00');