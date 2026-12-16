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

-- Categorie
INSERT INTO categorie(id_categorie,libelle)
VALUES
(1,'Vip'),
(2,'Standard');
INSERT INTO statut(id_statut,libelle)
VALUES
(1,'Payee'),
(2,'Annuler');

INSERT INTO historique_prix_itineraire
(id_itineraire, prix_unitaire, id_categorie, date_application) VALUES
(1, 25000, 1, '2026-01-01 08:00:00'),
(2, 40000, 1, '2026-01-01 08:00:00'),
(3, 50000, 2, '2026-01-01 08:00:00');


-- Clients
-- Clients
INSERT INTO client (nom, telephone, email) VALUES
('Miaro', '0343433434', 'miaro@gmail.com'),
('Izaia', '0383833838', 'izaia@gmail.com'),
('Rakoto', '0322222233', 'rakoto@gmail.com'),
('Rabe', '0334445566', 'rabe@gmail.com'),
('Andry', '0345556677', 'andry@gmail.com');


-- Départs de test
INSERT INTO depart (id_vehicule, id_itineraire,id_categorie, date_depart) VALUES

-- Départs vers Antsirabe
(1, 1,1 ,'2026-12-20 06:00:00'),
(2, 1,2 ,'2026-12-20 08:00:00'),
(3, 1,1 ,'2026-12-21 07:00:00'),

-- Départs vers Toamasina
(1, 2,1, '2026-12-20 05:00:00'),
(2, 2,1, '2026-12-21 06:00:00'),
(3, 2,2, '2026-12-22 07:00:00'),

-- Départs vers Mahajanga
(1, 3,2, '2026-12-20 04:00:00'),
(2, 3,2, '2026-12-21 05:00:00'),
(3, 3,1, '2026-12-22 06:00:00');


-- Réservations de test
INSERT INTO reservation
(id_client,id_statut, id_depart, nombre_places, date_reservation) VALUES

-- Réservations de Miaro (id_client = 1)
(1,1, 1, 2, '2026-12-18 10:00:00'),
(1,2, 2, 1, '2026-12-18 11:00:00'),
(1,1, 4, 3, '2026-12-18 14:00:00'),
(1,2, 7, 2, '2026-12-19 08:00:00'),

-- Réservations de Izaia (id_client = 2)
(2,1, 1, 1, '2026-12-18 12:00:00'),
(2,2, 3, 2, '2026-12-19 09:00:00'),
(2,1, 5, 4, '2026-12-19 10:00:00'),
(2,2, 8, 2, '2026-12-19 11:00:00');


-- Les 03 roles: ('admin', 'gestionnaire', 'employe')
INSERT INTO role (id, libelle)
VALUES (1, 'admin'),
(2, 'gestionnaire'),
(3, 'employe');

INSERT INTO utilisateur (pseudo, mdp_hash, id_role)
VALUES 
('admin', '$2y$12$FHevZ1GjzIIi7Kv.yZjKaOFz4SYelw0SOill9K5rANbeJbAPxUyK6', 1),
('gestionnaire', '$2y$12$jwiXUUGbp.TZxL0cwm.RcOg9yj7m6RF.F4hgGadSLpR4Yx3g3koQG', 2),
('employe', '$2y$12$HF3SCCun/7R5gCvRLUAEWesxTvSqNCRywhKnhJIK69hLBEcREpJKW', 3);

