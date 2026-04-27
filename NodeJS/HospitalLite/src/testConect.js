import { connectToDataBase, disconnectFromDatabase } from "./database.js";

const testConnection = async () => {
    try {
        const db = await connectToDataBase();
        const result = await db.command({ping: 1});
        
        console.log('Mongo ping is OK: ', result);
        
    } catch (error) {
        console.error('Une erreur lors de la connexion au database', error)
    } finally{
        await disconnectFromDatabase();
    }
}
testConnection();