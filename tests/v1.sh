#!/bin/bash

BASE="http://localhost:8000/api/v1"
DEST="${1:-tests/baseline}"

# Arrêter le script en cas d'erreur
set -e

# Créer le dossier
mkdir -p "$DEST"

echo "Début des tests V1..."

# 1. Liste
curl -fSs "$BASE/commandes" -o "$DEST/01_liste.json"
echo "Test 1 OK"

# 2. Détail 1
curl -fSs "$BASE/commandes/1" -o "$DEST/02_detail_1.json"
echo "Test 2 OK"

# 3. Détail 7
curl -fSs "$BASE/commandes/7" -o "$DEST/03_detail_7.json"
echo "Test 3 OK"

# 4. Commande inexistante (404 attendu)
curl -sS "$BASE/commandes/9999" -o "$DEST/04_introuvable.json"
echo "Test 4 OK"

# 5. Création invalide
curl -sS -X POST "$BASE/commandes" \
-H "Content-Type: application/json" \
-d '{}' \
-o "$DEST/05_creation_invalide.json"
echo "Test 5 OK"

# 6. Création avec valeurs invalides
curl -sS -X POST "$BASE/commandes" \
-H "Content-Type: application/json" \
-d '{"id_client":0,"id_depart":0,"nombre_places":0}' \
-o "$DEST/06_creation_zero.json"
echo "Test 6 OK"

echo "Tous les appels ont été exécutés."

