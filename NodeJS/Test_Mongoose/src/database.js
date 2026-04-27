/*----------------------------------------------------------
IMPORTATION DE LA METHODE CONNECT ET DISCONNECT DE MONGOOSE
-----------------------------------------------------------*/
import {connect, disconnect} from "mongoose";

const MONGO_URL = 'mongodb+srv://famoushighfive_db_user:Jesuisriche2026@cluster0.h72o3qd.mongodb.net/maillots_db?retryWrites=true&w=majority&appName=Cluster0'

/*------------------------------------------------------------
CONNEXION TO DATABASE
-------------------------------------------------------------*/
export const connectDB = async () => {
    try {
        await connect(MONGO_URL);
        console.log('Mongo Connected !')
    } catch (error) {
        console.error('Erreur a la connection de la base de donnée', error);
    }
};

/*------------------------------------------------------------
DISCONNEXION TO DATABASE
-------------------------------------------------------------*/
export const closeDB = async () => {
    try {
        await disconnect();
        console.log('Mongo Disconnected !')
    } catch (error) {
        console.error('Erruer lors de la deconnection a la database', error);
    }
}

// connectDB();
// closeDB();
