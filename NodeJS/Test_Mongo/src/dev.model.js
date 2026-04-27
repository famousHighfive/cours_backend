import { connectToDatabase, disconnectFromDatabase } from "./db.js";

/*----------------------------

-----------------------------*/

async function createData() {
    try {
        // on se connecte à la base de données 
        const db = await connectToDatabase();
        // on cree la collection "devs" dans la base de données, si elle n'existe pas déjà, sinon on y accède directement
        const devs = db.collection("devs");

        // Create One
        const { insertedId } = await devs.insertOne({
            ln: "Delta",
            fn: "Charly",
            stack: ["JavaScript", "Node.js", "tailwinds"],
            city: "Porto-Novo"
        });

        // Create Many
        const fourDevs = await devs.insertMany([
            {
                ln: "Echo",
                fn: "LEBRON",
                stack: ["JavaScript", "Node.js", "tailwinds"],
                city: "Porto-Novo"
            },
            {
                ln: "Fox",
                fn: "LES",
                stack: ["JavaScript", "Node.js", "tailwinds"],
                city: "Porto-Novo"
            },
            {
                ln: "Luc",
                fn: "DOVONON",
                stack: ["JavaScript", "Node.js", "tailwinds"],
                city: "Cotonou"
            },
            {
                ln: "Raoul",
                fn: "GOOD",
                stack: ["JavaScript", "Node.js", "tailwinds"],
                city: "Savalou"
            }
        ]);


    } catch (error) {
        console.error(error);
    } finally {
        await disconnectFromDatabase();
    }

}

createData();