import { MongoClient } from "mongodb";

const MONGO_URL = 'mongodb+srv://famoushighfive_db_user:Jesuisriche2026@cluster0.h72o3qd.mongodb.net/?appName=Cluster0';

/*------------------------------------------------------------- 
on cree la base de données dans le code pour éviter de devoir la créer manuellement dans MongoDB Atlas, elle sera créée automatiquement lors de la première insertion de données dans une collection.
-------------------------------------------------------------*/
const DB_NAME = 'highfive_db';

/*----------------------------
MongoDB Client Instance : on crée une instance du client MongoDB qui sera utilisée pour se connecter à la base de données.
-----------------------------*/
const client = new MongoClient(MONGO_URL);

/*----------------------------
Database Connection Functions
-----------------------------*/
export async function connectToDatabase() {
  try {
    await client.connect();
    const db = client.db(DB_NAME);
    return db; // pour avoir accès à la base de données dans d'autres fichiers et éviter de se reconnecter à chaque fois
  } catch (error) {
    console.error('Error connecting to database:', error);
    throw error;
  }
};

/*----------------------------
Database Disconnection Function
-----------------------------*/
export async function disconnectFromDatabase() {
  try {
    await client.close();
  } catch (error) {
    console.error('Error disconnecting from database:', error);
    throw error;
  }
};