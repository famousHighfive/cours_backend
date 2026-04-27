import {connect, disconnect} from 'mongoose';

const MONGO_URL = 'mongodb+srv://famoushighfive_db_user:Jesuisriche2026@cluster0.h72o3qd.mongodb.net/highfive_db?retryWrites=true&w=majority&appName=Cluster0'

const DB_NAME = 'highfive_db';

/*---------------------------------------------
Database Connection Functions
----------------------------------------------*/
export async function connectDb() {
  try {
    await connect(MONGO_URL);
    console.log('Mongo connected !');
    
  } catch (error) {
    console.error('Error connecting to database:', error);
    throw error;
  }
};

/*---------------------------------------------
Database Disconnection Function
----------------------------------------------*/
export async function closeConnection() {
  try {
    await disconnect();
    console.log('Mongo disconnected !');
    
  } catch (error) {
    console.error('Error disconnecting from database:', error);
    throw error;
  }
};

// connectDb();

// closeConnection();