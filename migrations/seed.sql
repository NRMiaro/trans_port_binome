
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


-- tsy mbola asiana depart

INSERT INTO client
(nom, telephone) VALUES 
('Miaro', '0343433434'),
('Izaia', '0383833838');

-- tsy mbola asiana reservation

-- depart test 
INSERT INTO depart (id_vehicule, id_itineraire, date_depart) VALUES
-- Départs vers Antsirabe
(1, 1, '2026-12-11 06:00:00'),
(2, 1, '2026-12-11 08:00:00'),
(3, 1, '2026-12-12 07:00:00'),

-- Départs vers Toamasina
(1, 2, '2026-12-11 05:00:00'),
(2, 2, '2026-12-12 06:00:00'),
(3, 2, '2026-12-13 07:00:00'),

-- Départs vers Mahajanga
(1, 3, '2026-12-11 04:00:00'),
(2, 3, '2026-12-12 05:00:00'),
(3, 3, '2026-12-13 06:00:00');



INSERT INTO reservation
(id_client, id_depart, nombre_places, date_reservation) VALUES

-- Réservations de Miaro (id_client = 1)
(1, 1, 2, '2026-12-09 10:00:00'),
(1, 2, 1, '2026-12-09 11:00:00'),
(1, 4, 3, '2026-12-09 14:00:00'),
(1, 7, 2, '2026-12-10 08:00:00'),

-- Réservations de Izaia (id_client = 2)
(2, 1, 1, '2026-12-09 12:00:00'),
(2, 3, 2, '2026-12-10 09:00:00'),
(2, 5, 4, '2026-12-10 10:00:00'),
(2, 8, 2, '2026-12-10 11:00:00');