import { connectToDatabase, disconnectFromDatabase } from "./db.js";

/*----------------------------
Test Database Connection : on teste la connexion à la base de données en envoyant une commande ping, si la connexion est réussie, on affiche un message de succès, sinon on affiche l'erreur.
-----------------------------*/

// le ping cest une commande spéciale qui permet de vérifier si la connexion à la base de données est opérationnelle, elle renvoie un objet avec un champ "ok" égal à 1 si la connexion est réussie, sinon elle renvoie une erreur.

async function testConnection() {
    try {
        const db = await connectToDatabase();
        const result = await db.command({ ping: 1 });
        console.log('MongoDB ping OK:', result);
    } catch (error) {
        console.error('Une erreur lors de la connection au database:', error);  
    }finally {
        await disconnectFromDatabase();
    }
}

testConnection();