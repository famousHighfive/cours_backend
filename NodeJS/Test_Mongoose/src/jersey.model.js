import {connectDB, closeDB} from './database.js';
import { Jersey } from './model/jerseys.js';

const run = async () => {
    // connexion a mongoDB
    await connectDB();

    // creation de la collection jerseys
    const jersey = new Jersey({
        name: 'Paris Saint-Germain Home Jersey 2023/24',
        size: 'XL',
        price: 89.99,
    });

    try {
        await jersey.save();
        console.log('Jersey saved successfully!');
    } catch (error) {
        console.error(error);
    } finally {
        await closeDB();
    }
}
run();