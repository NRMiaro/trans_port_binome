PRAGMA foreign_keys = OFF;

DROP TABLE IF EXISTS "lieu";
DROP TABLE IF EXISTS "vehicule";
DROP TABLE IF EXISTS "itineraire";
DROP TABLE IF EXISTS "lieu";
DROP TABLE IF EXISTS "categorie";
DROP TABLE IF EXISTS "itineraire";
DROP TABLE IF EXISTS "historique_prix_itineraire";
DROP TABLE IF EXISTS "depart";
DROP TABLE IF EXISTS "client";
DROP TABLE IF EXISTS "reservation";
DROP VIEW if exists "v_lieux_itineraire";
DROP VIEW if exists "v_depart";
DROP VIEW if exists "v_place_restante_par_itineraire";
DROP VIEW if exists "v_nombre_place_restante_par_depart";
DROP VIEW if exists "v_detail_depart";
DROP TABLE IF EXISTS "utilisateur";
DROP TABLE IF EXISTS "role";
DROP TABLE IF EXISTS "statut";

PRAGMA foreign_keys = ON;

CREATE TABLE lieu (
    id_lieu INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE vehicule (
    id_vehicule INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle VARCHAR(50) NOT NULL,
    nombre_place INTEGER NOT NULL CHECK (nombre_place > 0)
);
CREATE TABLE statut(
    id_statut INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle VARCHAR(20)
);
CREATE TABLE itineraire (
    id_itineraire INTEGER PRIMARY KEY AUTOINCREMENT,
    id_lieu_depart INTEGER NOT NULL,
    id_lieu_arrivee INTEGER NOT NULL,

    FOREIGN KEY (id_lieu_depart) REFERENCES lieu(id_lieu),
    FOREIGN KEY (id_lieu_arrivee) REFERENCES lieu(id_lieu)
);

CREATE TABLE historique_prix_itineraire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_itineraire INTEGER NOT NULL,
    id_categorie INTEGER NOT NULL,
    prix_unitaire INTEGER NOT NULL CHECK (prix_unitaire > 0),
    date_application DATETIME NOT NULL,

    FOREIGN KEY (id_itineraire) REFERENCES itineraire(id_itineraire),
    FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie),

    UNIQUE (id_itineraire, id_categorie, date_application)
);



CREATE TABLE depart (
    id_depart INTEGER PRIMARY KEY AUTOINCREMENT,
    id_vehicule INTEGER NOT NULL,
    id_itineraire INTEGER NOT NULL,
    id_categorie INTEGER NOT NULL,
    date_depart DATETIME NOT NULL,

    FOREIGN KEY (id_vehicule) REFERENCES vehicule(id_vehicule),
    FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie),
    FOREIGN KEY (id_itineraire) REFERENCES itineraire(id_itineraire)
    FOREIGN KEY (id_itineraire) REFERENCES itineraire(id_itineraire)
);

CREATE TABLE client (
    id_client INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(50) NOT NULL,
    telephone VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE reservation (
    id_reservation INTEGER PRIMARY KEY AUTOINCREMENT,
    id_client INTEGER NOT NULL,
    id_statut INTEGER NOT NULL,
    id_depart INTEGER NOT NULL,
    nombre_places INTEGER NOT NULL CHECK (nombre_places > 0),
    date_reservation DATETIME NOT NULL,

    FOREIGN KEY (id_depart) REFERENCES depart(id_depart),
    FOREIGN KEY (id_statut) REFERENCES statut(id_statut),
    FOREIGN KEY (id_client) REFERENCES client(id_client)
);

CREATE TABLE categorie(
    id_categorie INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle VARCHAR(20)
);



-- view pour les noms de lieux des itineraires
CREATE view v_lieux_itineraire as
SELECT i.id_itineraire as id_itineraire, l1.libelle as lieu_depart, l2.libelle as lieu_arrivee FROM itineraire i 
JOIN lieu l1
ON i.id_lieu_depart = l1.id_lieu
JOIN lieu l2 
ON i.id_lieu_arrivee = l2.id_lieu;

-- view pour les noms de lieux de trajet
CREATE VIEW v_depart as 
SELECT i.id_itineraire as id_itineraire , l1.libelle as lieu_depart, l2.libelle as lieu_arrivee ,
    c.libelle AS categorie,
 d.date_depart ,d.id_depart
FROM depart d
JOIN itineraire i 
    ON d.id_itineraire = i.id_itineraire
JOIN categorie c 
    ON d.id_categorie = c.id_categorie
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
    c.libelle AS categorie,
    DATE(d.date_depart) AS date_depart,
    TIME(d.date_depart) AS heure_depart,
    v.nombre_place AS capacite,
    COALESCE(SUM(r.nombre_places), 0) AS places_reservees,
    v.nombre_place - COALESCE(SUM(r.nombre_places), 0)
        AS places_restantes
FROM depart d
JOIN vehicule v
ON d.id_vehicule = v.id_vehicule
JOIN categorie c
ON d.id_categorie = c.id_categorie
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

-- AUTHENTIFICATION
CREATE TABLE role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL CHECK (libelle IN ('admin', 'gestionnaire', 'employe'))
);

CREATE TABLE utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pseudo VARCHAR(50) NOT NULL UNIQUE,
    mdp_hash VARCHAR(200) NOT NULL,
    id_role INTEGER,

    FOREIGN KEY (id_role) REFERENCES role(id)
);

CREATE VIEW v_montant_reservation AS
SELECT
    r.id_reservation,
    c.nom AS client,
    r.nombre_places,

    (
        SELECT h.prix_unitaire
        FROM historique_prix_itineraire h
        WHERE h.id_itineraire = d.id_itineraire
          AND h.id_categorie = d.id_categorie
          AND h.date_application <= d.date_depart
        ORDER BY h.date_application DESC
        LIMIT 1
    ) * r.nombre_places AS montant,

    s.libelle AS statut,
    r.date_reservation AS date_cmd

FROM reservation r

JOIN client c
    ON c.id_client = r.id_client

JOIN depart d
    ON d.id_depart = r.id_depart

JOIN statut s
    ON s.id_statut = r.id_statut;