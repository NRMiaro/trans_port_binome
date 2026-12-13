Objectif : mettre des categorie dans chaque depart : exemple : un depart a deux categorie (Vip et standard ) 


ETAPE 1 : Creation des tables (En cours)
-[x] Table categorie(id_categorie,libelle)
-[X] Table depart(id_depart ,id_vehicule,id_categorie,id_itineraire, date_depart)
-[X] Creation  ou modification de view si necessaire
-[x] Creation des donnees de test
-[x] Test si tout va bien

ETAPE 2 : Creation des entiter 
-[] Creation du CategorieModel 
    *[x] Avec les crud findAll et findById
    *[] ajout de categorie 

-[] Modification du DepartModel
    *[] modificaiton des requete necessaire
    *[] ajout de la fonction ajouterDepart 
    *[] Modification ou ajout  de la fonction detailleDepart 

ETAPE 3 : Gestion des routes
-[] Ajouter les routes necessairent au categorie si necessaire 


ETAPE 4  : Controlleur 
-[]  Creation du CategorieController si necessaire 
-[]  Modification du DepartController si necessaire 

ETAPE 5 : Interface 
-[] Creation de la page Liste des depart avec leur categorie
-[] Creation de la page d'ajout et modification de depart 
-[] Creation de la page detail d'un depart 
