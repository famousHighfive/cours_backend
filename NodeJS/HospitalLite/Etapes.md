<!-- 1 - initialisation de module -->
 - npm init -y
    * renplacer common.js par module
<!-- 2 - installation de mongodb -->
 - npm install mongodb
 <!-- 3 - creation du dossier src -->
 <!-- 4 - creation du fichier database.js -->


Points forts dans database.js

Séparation claire des sections

Import, URL, nom de DB, client, fonctions connect/disconnect.

Les commentaires sont très explicites, c’est super pour la lisibilité.

Utilisation de variables d’environnement

process.env.MONGO_URL et process.env.DB_NAME → sécurité et flexibilité.

Client unique MongoClient

Tu crées le client une seule fois et tu le réutilises, ce qui évite de multiples connexions inutiles.

Fonctions asynchrones pour connect/disconnect

async/await est bien utilisé.

Les erreurs sont correctement capturées et affichées avec console.error.

Retour de l’objet db

La fonction connectToDataBase() renvoie la base, donc tu peux l’utiliser dans tous tes fichiers pour faire des opérations sur tes collections.
