# Recréer la base de données

Depuis la racine du projet, ouvrir la base SQLite :

```sh
sqlite3 database/taxi_brousse.db
```

À chaque nouvelle entrée dans le terminal SQLite, activer les clés étrangères :

```sql
PRAGMA foreign_keys = ON;
```

Puis, dans le terminal SQLite, exécuter le schéma et les données de départ :

```sql
.read migrations/schema.sql
.read migrations/seed.sql
```

La commande `schema.sql` recrée les tables. `seed.sql` ajoute les données initiales.
