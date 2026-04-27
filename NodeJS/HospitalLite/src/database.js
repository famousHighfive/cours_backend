/*------------------------------------------------
IMPORTATION DU MODULE MONGO BD
-------------------------------------------------*/
import { MongoClient } from "mongodb";
import dotenv from "dotenv";
dotenv.config();

/*------------------------------------------------
URL DE CONNEXION AU CLUSTER
-------------------------------------------------*/
const MONGO_URL = process.env.MONGO_URL;

/*------------------------------------------------
BASE DE DONNEE
-------------------------------------------------*/
const DB_NAME = process.env.DB_NAME;

/*------------------------------------------------
CREATION D'UN CLIENT
-------------------------------------------------*/
const client = new MongoClient(MONGO_URL);
let db;

/*------------------------------------------------
FUNCTION DE CONNEXION A LA BASE DE DONNEE
-------------------------------------------------*/
export const connectToDataBase = async () => {

    if (db) return db; // retourne la base si déjà connectée

    try {
        
        await client.connect();  // connection réelle au cluster MongoDB

        db = client.db(DB_NAME);  // méthode pour accéder à la base de données

        return db; // je rends ma base de donnée accessible

    } catch (error) {
        // Au cas ou la connexion échoue
        console.error('Erreur lors de la connection a la base de donnée', error);
        throw error;
    }
}

/*------------------------------------------------
FUNCTION DE DECONNEXION A LA BASE DE DONNEE
-------------------------------------------------*/
export const disconnectFromDatabase = async () => {
    try {

        await client.close();  // deconnexion a la base de donnée

    } catch (error) {
        console.error('Erreur lors de la deconnection a la base de donnée', error);
        throw error;
    }
}