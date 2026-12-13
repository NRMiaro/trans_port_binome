Objectif : mettre des categorie dans chaque depart : exemple : un depart a deux categorie (Vip et standard ) 


ETAPE 1 : Creation des tables (En cours)
-[x] Table categorie(id_categorie,libelle)
-[X] Table depart(id_depart ,id_vehicule,id_categorie,id_itineraire, date_depart)
-[X] Creation  ou modification de view si necessaire
-[x] Creation des donnees de test
-[x] Test si tout va bien

ETAPE 2 : Creation des entiter 
-[x] Creation du CategorieModel 
    *[x] Avec les crud findAll et findById
    *[x] ajout de categorie 

-[x] Modification du DepartModel
    *[x] modificaiton des requete necessaire
    *[x] ajout de la fonction ajouterDepart 
    *[x] Modification ou ajout  de la fonction detailleDepart 

ETAPE 3 : Gestion des routes
-[x] Ajouter les routes pour la liste des depart
-[x] Ajouter les routes pour le detail  de chaque depart
-[x] Ajouter les routes pour le modification  de chaque depart


ETAPE 4  : Controlleur 
-[x]  Modification ou creation du DepartController si necessaire 
-[X] Ajout du controlle d'ajout de depart
-[X] Ajout du controlle de modification  de depart

ETAPE 5 : Interface 
-[x] Creation de la page Liste des depart avec leur categorie
-[X] Creation de la page d'ajout de depart 
-[] Creation de la page d'ajout et modification de depart 
-[x] Creation de la page detail d'un depart 


ETAPE 6 : Faire le test de tout les fonctions si tout marche 
- [x] Test d'ajout de depart
- [x] Test pour voir le detail d'un depart 
