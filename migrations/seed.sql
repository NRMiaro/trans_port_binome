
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
INSERT INTO depart (id_vehicule, id_itineraire,date_depart)
VALUES
()