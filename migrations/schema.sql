PRAGMA foreign_keys = OFF;

DROP TABLE IF EXISTS "lieu";
DROP TABLE IF EXISTS "vehicule";
DROP TABLE IF EXISTS "itineraire";
DROP TABLE IF EXISTS "lieu";
DROP TABLE IF EXISTS "itineraire";
DROP TABLE IF EXISTS "historique_prix_itineraire";
DROP TABLE IF EXISTS "depart";
DROP TABLE IF EXISTS "client";
DROP TABLE IF EXISTS "reservation";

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
    prix_unitaire REAL NOT NULL, -- en Ariary
    date_application DATETIME NOT NULL,

    FOREIGN KEY (id_itineraire) REFERENCES itineraire(id_itineraire)
);

CREATE TABLE depart (
    id_depart INTEGER PRIMARY KEY AUTOINCREMENT,
    id_vehicule INTEGER NOT NULL,
    id_itineraire INTEGER NOT NULL,
    date_depart DATETIME NOT NULL,

    FOREIGN KEY (id_vehicule) REFERENCES vehicule(id_vehicule),
    FOREIGN KEY (id_itineraire) REFERENCES itineraire(id_itineraire)
);

CREATE TABLE client (
    id_client INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(50) NOT NULL,
    telephone VARCHAR(50) NOT NULL
);


CREATE TABLE reservation (
    id_reservation INTEGER PRIMARY KEY AUTOINCREMENT,
    id_client INTEGER NOT NULL,
    id_depart INTEGER NOT NULL,
    nombre_places INTEGER NOT NULL CHECK (nombre_places > 0),
    date_reservation DATETIME NOT NULL,

    FOREIGN KEY (id_depart) REFERENCES depart(id_depart),
    FOREIGN KEY (id_client) REFERENCES client(id_client)
);

