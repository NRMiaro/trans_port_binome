# TODO — Projet TransPort (taxi-brousse)

> Objectif : reprendre le projet sur une base claire, avancer par étapes et éviter que les deux membres modifient les mêmes éléments sans coordination.
>
> **Règle de travail :** le fichier `modele.md` validé à deux est la référence fonctionnelle. Si une décision métier change, mettez d'abord `modele.md` à jour, puis adaptez le SQL et le code.

## 0. État de départ constaté

- [x] Réorganisation du projet et récupération des changements de `main`.
- [x] Structure MVC présente : `Controller/`, `Model/`, `views/`, `config/`, `migrations/`.
- [x] Modèles présents : `ItineraireModel`, `DepartModel`, `ReservationModel`, `LieuModel`, `VehiculeModel`, `HistoriquePrixItineraireModel`.
- [x] Premières vues d'itinéraires et de départs présentes.
- [x] Connexion SQLite configurée dans `app/config/config.php`.
- [x] Règle `.gitignore` ajoutée pour `/database/*.db`.
- [ ] **Attention : le ZIP fourni contient encore un ancien schéma SQL.** `migrations/schema.sql` ne contient pas encore la table `client`, et `reservation` ne contient pas encore `id_client`, `prix_unitaire` ni `statut`. Il faut aligner le schéma avec le `modele.md` validé avant de développer les réservations.
- [ ] `DatabaseFactory` crée la connexion PDO, mais l'activation de `PRAGMA foreign_keys = ON` à chaque connexion n'est pas encore visible dans cette classe.
- [ ] Certaines vues utilisent encore des données statiques et certaines routes/liens de navigation ne correspondent pas encore aux routes déclarées.
- [ ] Le filtrage des départs et la disponibilité réelle des places restent à implémenter.

---

## 1. Priorité 1 — Stabiliser les règles et la base de données

### Binôme : à faire ensemble

- [ ] Relire et valider définitivement `modele.md`.
- [ ] Confirmer qu'une réservation concerne **un seul départ**.
- [ ] Confirmer les valeurs possibles du statut d'une réservation (par exemple `confirmee`, `annulee`).
- [ ] Décider si le prix est stocké en `INTEGER` (Ariary) ou en `REAL`.
- [ ] Décider si le téléphone d'un client peut être partagé.
- [ ] Décider la règle de suppression d'un client ayant déjà des réservations.
- [ ] Définir les rôles et leurs permissions avant de développer l'authentification.

### Membre A — Schéma et données

- [ ] Mettre à jour `migrations/schema.sql` selon `modele.md`.
  - [ ] Ajouter `client`.
  - [ ] Ajouter `id_client` à `reservation`.
  - [ ] Ajouter `prix_unitaire` à `reservation`.
  - [ ] Ajouter `statut` à `reservation` avec une contrainte `CHECK`.
  - [ ] Conserver `id_depart` et `nombre_places` directement dans `reservation`.
  - [ ] Ajouter les contraintes `CHECK` décidées dans le modèle.
- [ ] Adapter `migrations/seed.sql` aux nouvelles colonnes et à la table `client`.
- [ ] Vérifier les clés étrangères et les contraintes avec des insertions de test volontairement invalides.
- [ ] Activer `PRAGMA foreign_keys = ON` à chaque connexion SQLite, puis vérifier que les FK sont réellement appliquées.
- [ ] Vérifier que le projet utilise un seul fichier SQLite de référence : `database/taxi_brousse.db`.
- [ ] Documenter comment recréer une base locale propre à partir du schéma et des données de test.

### Membre B — Vérification fonctionnelle de la base

- [ ] Comparer chaque table de `modele.md` avec `migrations/schema.sql`.
- [ ] Vérifier les relations et cardinalités.
- [ ] Écrire des requêtes SQL de vérification :
  - [ ] itinéraires avec lieux de départ et d'arrivée ;
  - [ ] départs avec itinéraire et véhicule ;
  - [ ] prix actuel de chaque itinéraire ;
  - [ ] réservations avec client et départ ;
  - [ ] places réservées et places restantes par départ.
- [ ] Vérifier les cas limites : aucun départ, aucune réservation, départ complet, réservation annulée.
- [ ] Relire les données de test pour qu'elles correspondent aux règles métier.

**Validation de l'étape :** le schéma SQL, les données de test et `modele.md` décrivent exactement le même modèle. Les contraintes FK et CHECK sont testées.

---

## 2. Priorité 2 — Fiabiliser les modèles (Models)

### Membre A — Itinéraires et prix

- [ ] Vérifier `ItineraireModel`.
- [ ] Ajouter/valider les méthodes nécessaires :
  - [ ] `findAll()`
  - [ ] `findById(int $id)`
  - [ ] `findByLieux(...)`
- [ ] Vérifier que les requêtes utilisent les bons noms de vues et de colonnes.
- [ ] Vérifier `HistoriquePrixItineraireModel`.
- [ ] Garantir la récupération du prix le plus récent par itinéraire.
- [ ] Retirer les méthodes de débogage temporaires des modèles.

### Membre B — Départs, véhicules et réservations

- [ ] Vérifier `DepartModel`.
- [ ] Corriger `findAllDisponiblesByItineraire()` : la requête actuelle référence incorrectement une vue comme s'il s'agissait d'une colonne/table.
- [ ] Préparer une méthode qui retourne les informations complètes d'un départ : itinéraire, lieux, véhicule, capacité et date.
- [ ] Vérifier `VehiculeModel` et `LieuModel`.
- [ ] Adapter `ReservationModel` au nouveau schéma.
- [ ] Ajouter les méthodes nécessaires pour lister les réservations d'un départ et calculer les places réservées.
- [ ] Ne pas dupliquer le calcul des places restantes dans plusieurs endroits : définir une requête ou méthode de référence.

**Règles communes pour les modèles :**
- [ ] Utiliser des requêtes préparées dès qu'une valeur vient d'une entrée utilisateur.
- [ ] Garder les modèles responsables de l'accès aux données, pas du rendu HTML.
- [ ] Utiliser des noms de méthodes cohérents et des types de retour explicites.
- [ ] Éviter `SELECT *` lorsque la requête peut sélectionner explicitement les colonnes nécessaires.

**Validation de l'étape :** chaque méthode est testée avec des données réelles de la base SQLite et retourne les résultats attendus.

---

## 3. Priorité 3 — Terminer le parcours public : itinéraires et départs

### Membre A — Itinéraires

- [ ] Vérifier la route de la liste des itinéraires (`/`).
- [ ] Vérifier `ItineraireController`.
- [ ] Afficher les itinéraires depuis la base, sans données statiques.
- [ ] Rendre la recherche fonctionnelle (le formulaire actuel pointe vers `itineraires.php`, qui n'est pas une route déclarée).
- [ ] Ajouter un lien vers les départs d'un itinéraire.
- [ ] Gérer proprement un identifiant d'itinéraire invalide ou inexistant.

### Membre B — Départs

- [ ] Créer/compléter `DepartController`.
- [ ] Déclarer les routes de liste et de détail des départs.
- [ ] Remplacer les données statiques de `app/views/depart.php` par les données venant des modèles.
- [ ] Afficher les départs futurs.
- [ ] Afficher le véhicule, la capacité, le prix actuel et les places restantes.
- [ ] Rendre les filtres fonctionnels : lieu, itinéraire, date et disponibilité (selon les filtres retenus).
- [ ] Remplacer les liens fictifs (`depart.php`, `detail-depart.php`) par les routes réelles de l'application.
- [ ] Remplacer les données statiques de `app/views/detail.php` par les données du départ sélectionné.
- [ ] Afficher les réservations du départ dans son détail.

**Validation de l'étape :** un utilisateur peut parcourir les itinéraires, consulter leurs départs, ouvrir un départ et voir ses informations réelles.

---

## 4. Priorité 4 — Gestion des clients et réservations

### Membre A — Clients

- [ ] Créer `ClientModel`.
- [ ] Prévoir la recherche d'un client par téléphone.
- [ ] Créer les écrans/formulaires de consultation et de création d'un client.
- [ ] Valider les champs côté serveur : nom et téléphone obligatoires.
- [ ] Appliquer la règle décidée pour les numéros partagés ou uniques.
- [ ] Empêcher une suppression qui violerait la règle de conservation des réservations.

### Membre B — Réservations

- [ ] Compléter `ReservationModel`.
- [ ] Créer `ReservationController`.
- [ ] Créer le formulaire de réservation pour un départ.
- [ ] Sélectionner un client existant ou créer un nouveau client selon le parcours retenu.
- [ ] Récupérer le prix en vigueur au moment de la réservation et le copier dans `reservation.prix_unitaire`.
- [ ] Vérifier que `nombre_places > 0`.
- [ ] Vérifier les places restantes avant d'accepter la réservation.
- [ ] Faire le contrôle de capacité et l'insertion dans une même transaction.
- [ ] Enregistrer le statut initial de la réservation.
- [ ] Afficher une confirmation avec le numéro de réservation, le départ, le nombre de places et le montant.
- [ ] Implémenter l'annulation en changeant le statut, sans supprimer l'enregistrement.

**Validation de l'étape :** une réservation simple fonctionne, une réservation impossible est refusée, une annulation libère les places et l'ancien prix reste inchangé après une modification tarifaire.

---

## 5. Priorité 5 — Authentification, utilisateurs et rôles

> À commencer après validation du parcours métier de réservation, sauf si le cahier des charges impose l'authentification plus tôt.

- [ ] Définir précisément les permissions Visiteur, Utilisateur, Gestionnaire et Administrateur.
- [ ] Créer la table `utilisateur`.
- [ ] Ajouter `id_utilisateur` à `reservation` si l'employé qui saisit la réservation doit être tracé.
- [ ] Créer les fonctions de connexion et de déconnexion.
- [ ] Stocker uniquement un hash de mot de passe (jamais le mot de passe en clair).
- [ ] Protéger les routes selon les rôles.
- [ ] Vérifier les autorisations côté serveur, pas seulement en masquant les boutons.
- [ ] Prévoir la gestion des comptes et des rôles par l'administrateur.
- [ ] Tester l'accès refusé pour chaque rôle non autorisé.

---

## 6. Priorité 6 — Qualité, sécurité et finition

### Qualité technique

- [ ] Ajouter des tests pour les modèles et les règles métier critiques.
- [ ] Tester les formulaires avec des champs vides, des identifiants invalides et des valeurs inattendues.
- [ ] Vérifier les erreurs 404 et les erreurs serveur.
- [ ] Vérifier l'échappement HTML des données affichées.
- [ ] Vérifier les requêtes SQL préparées.
- [ ] Vérifier les transactions de réservation.
- [ ] Exécuter les tests du projet (`composer test`).
- [ ] Exécuter l'analyse statique (`composer analyse`) ou `composer check` si disponible et configuré.

### Interface

- [ ] Uniformiser les en-têtes, pieds de page, titres et boutons.
- [ ] Vérifier tous les liens et formulaires.
- [ ] Vérifier l'affichage sur petit écran.
- [ ] Ajouter des messages de succès, d'erreur et d'absence de résultats.
- [ ] Supprimer les données de démonstration restantes une fois les vues reliées à la base.

### Documentation et livraison

- [ ] Mettre à jour `README.md` avec les étapes réelles d'installation et de lancement du projet.
- [ ] Documenter la création/réinitialisation de la base locale.
- [ ] Vérifier que `.env`, les bases locales, `vendor/` et les fichiers privés ne sont pas versionnés.
- [ ] Vérifier `git status` avant chaque commit.
- [ ] Faire des commits petits et descriptifs.
- [ ] Pousser les branches et intégrer les changements régulièrement.
- [ ] Faire une démonstration complète du parcours prévu par le cahier des charges.

---

## 7. Organisation du binôme et règles Git

### Répartition proposée

| Sujet | Membre A | Membre B |
|---|---|---|
| Modèle de données | Schéma SQL, migrations, seeds | Relecture du modèle, requêtes de contrôle |
| Modèles | Itinéraire, prix, lieu | Départ, véhicule, réservation |
| Parcours public | Liste/recherche d'itinéraires | Liste/détail des départs |
| Réservation | Gestion des clients | Création et annulation des réservations |
| Intégration | Relecture croisée et tests | Relecture croisée et tests |

La répartition est une proposition : échangez les tâches si les compétences ou disponibilités le nécessitent. Évitez que les deux personnes modifient simultanément le même fichier.

### Workflow pour chaque tâche

1. Se mettre à jour :
   ```bash
   git checkout main
   git pull origin main
   ```
2. Créer une branche dédiée :
   ```bash
   git checkout -b feature/nom-de-la-tache
   ```
3. Travailler sur une tâche précise et tester localement.
4. Vérifier les changements :
   ```bash
   git status
   git diff
   ```
5. Faire un commit descriptif :
   ```bash
   git add fichiers-modifies
   git commit -m "feat: description courte"
   ```
6. Pousser la branche :
   ```bash
   git push -u origin feature/nom-de-la-tache
   ```
7. Relire et intégrer le changement dans `main` après validation.
8. Revenir sur `main` et récupérer les changements intégrés.

### Conventions de commits proposées

- `feat:` nouvelle fonctionnalité
- `fix:` correction
- `refactor:` réorganisation sans changement fonctionnel
- `test:` ajout ou correction de tests
- `docs:` documentation
- `chore:` configuration et maintenance

### Règles de coordination

- [ ] Une tâche = un responsable clairement identifié.
- [ ] Une tâche n'est terminée que si elle fonctionne et a été vérifiée.
- [ ] Avant de modifier une table ou une règle métier, prévenir le binôme et mettre `modele.md` à jour si nécessaire.
- [ ] Ne jamais committer une base SQLite locale contenant des données personnelles ou des données de travail non destinées au dépôt.
- [ ] Ne pas travailler directement sur `main`.
- [ ] À chaque séance, noter les tâches terminées, en cours et bloquées dans ce fichier.

---

## 8. Prochaine séance : ordre de travail conseillé

1. [ ] Les deux membres valident `modele.md` et tranchent les points ouverts indispensables.
2. [ ] Le membre A met à jour `schema.sql` et `seed.sql`.
3. [ ] Le membre B vérifie les requêtes SQL et teste les contraintes sur une base recréée.
4. [ ] Les deux membres comparent le schéma obtenu avec `modele.md`.
5. [ ] Une fois la base validée, chacun commence sa branche sur les modèles et le parcours qui lui est attribué.

**Ne commencez pas plusieurs fonctionnalités en parallèle tant que le schéma de données n'est pas stabilisé.** C'est le point de dépendance principal pour éviter de refaire le travail.
