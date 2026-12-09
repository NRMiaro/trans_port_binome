# Modèle de données : gestion d'un service de taxi-brousse

> Brouillon à relire et valider à deux. Tout ce qui est marqué **(à décider)** est un point ouvert.

## 1. L'histoire en quelques phrases

Une gare routière gère des **itinéraires** (ex. Antananarivo → Antsirabe).

Chaque jour, des **départs** sont programmés : un départ = un itinéraire + un véhicule + une date.

Un **client** (passager) fait une **réservation** auprès d'un employé de la gare. Une réservation concerne un seul départ et indique le nombre de places souhaitées.

## 2. Correspondance avec les entités du cahier des charges

| Cahier des charges | Dans notre projet | Table |
|---|---|---|
| Customer | Le passager | `client` (nouveau) |
| Product | Le trajet vendu : l'itinéraire, avec son prix | `itineraire` (existant) |
| User | Employé, gestionnaire, administrateur | `utilisateur` (étape suivante, voir §6) |

Tables métier conservées telles quelles : `lieu`, `vehicule`, `depart`, `historique_prix_itineraire`.

## 3. Schéma

```mermaid
erDiagram
    LIEU ||--o{ ITINERAIRE : "lieu de départ"
    LIEU ||--o{ ITINERAIRE : "lieu d'arrivée"
    ITINERAIRE ||--o{ HISTORIQUE_PRIX_ITINERAIRE : "a des prix"
    ITINERAIRE ||--o{ DEPART : "est desservi par"
    VEHICULE ||--o{ DEPART : effectue
    CLIENT ||--o{ RESERVATION : passe
    DEPART ||--o{ RESERVATION : concerne
```

## 4. Tables : attributs, types, clés, contraintes

Types SQLite utilisés comme dans `schema.sql` actuel. PK = clé primaire, FK = clé étrangère.

### lieu (existant)

| Attribut | Type | Contraintes |
|---|---|---|
| id_lieu | INTEGER | PK, autoincrément |
| libelle | VARCHAR(50) | NOT NULL |

### vehicule (existant)

| Attribut | Type | Contraintes |
|---|---|---|
| id_vehicule | INTEGER | PK, autoincrément |
| libelle | VARCHAR(50) | NOT NULL |
| nombre_place | INTEGER | NOT NULL, CHECK > 0 |

### itineraire (existant)

| Attribut | Type | Contraintes |
|---|---|---|
| id_itineraire | INTEGER | PK, autoincrément |
| id_lieu_depart | INTEGER | NOT NULL, FK → lieu |
| id_lieu_arrivee | INTEGER | NOT NULL, FK → lieu |

Contrainte supplémentaire à ajouter : `CHECK (id_lieu_depart <> id_lieu_arrivee)`.

### historique_prix_itineraire (existant)

| Attribut | Type | Contraintes |
|---|---|---|
| id | INTEGER | PK, autoincrément |
| id_itineraire | INTEGER | NOT NULL, FK → itineraire |
| prix_unitaire | REAL | NOT NULL |
| date_application | DATETIME | NOT NULL |

Le prix actuel d'un itinéraire est la ligne avec la `date_application` la plus récente.

### depart (existant)

| Attribut | Type | Contraintes |
|---|---|---|
| id_depart | INTEGER | PK, autoincrément |
| id_vehicule | INTEGER | NOT NULL, FK → vehicule |
| id_itineraire | INTEGER | NOT NULL, FK → itineraire |
| date_depart | DATETIME | NOT NULL |

### client (nouveau)

| Attribut | Type | Contraintes |
|---|---|---|
| id_client | INTEGER | PK, autoincrément |
| nom | VARCHAR(100) | NOT NULL |
| telephone | VARCHAR(20) | NOT NULL |
| date_creation | DATETIME | NOT NULL, défaut = maintenant |

### reservation (existant, modifié)

| Attribut | Type | Contraintes |
|---|---|---|
| id_reservation | INTEGER | PK, autoincrément |
| id_client | INTEGER | NOT NULL, FK → client (ajouté) |
| id_depart | INTEGER | NOT NULL, FK → depart |
| nombre_places | INTEGER | NOT NULL, CHECK > 0 |
| prix_unitaire | REAL | NOT NULL, CHECK >= 0 |
| date_reservation | DATETIME | NOT NULL |

## 5. Règles de gestion

1. **Places restantes d'un départ** = `vehicule.nombre_place` moins la somme des `nombre_places` des réservations dont le statut n'est pas annulé. Cette valeur est **calculée**, jamais stockée.

2. **Vérification à la réservation** : refuser si le nombre de places demandé dépasse les places restantes. Le contrôle et l'insertion se font dans une même transaction.

3. **Prix figé** : à la création d'une réservation, on copie le prix en vigueur dans `prix_unitaire`. Un changement de tarif ultérieur ne modifie pas les anciennes réservations.

4. **Annulation** plutôt que suppression d'une réservation : passer `statut` à `annulee` (**à décider, à justifier dans la note de recherche**).

5. **Suppression d'un client** : refusée s'il a des réservations (**à décider**).

6. SQLite n'applique pas les clés étrangères par défaut : exécuter `PRAGMA foreign_keys = ON` à chaque connexion (**à vérifier dans `DatabaseFactory`**).

## 6. À venir : utilisateurs et rôles

- Table `utilisateur` : `id_utilisateur`, `nom`, `email` (unique), `mot_de_passe_hash`, `role`.
- Colonne `reservation.id_utilisateur` : l'employé qui a saisi la réservation.
- Rôles du cahier : Visiteur, Utilisateur (employé), Gestionnaire, Administrateur. Droits à définir :

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Voir les itinéraires et départs | | | | |
| Créer / modifier un client | | | | |
| Créer une réservation | | | | |
| Annuler une réservation | | | | |
| Modifier itinéraires, prix, véhicules | | | | |
| Voir le tableau de bord | | | | |
| Gérer les comptes et les droits | | | | |

## 7. Points ouverts

- Prix en `REAL` ou en `INTEGER` (l'Ariary n'a pas de centimes en pratique) (**à décider**).
- Téléphone du client unique ou non (une famille peut partager un numéro) (**à décider**).