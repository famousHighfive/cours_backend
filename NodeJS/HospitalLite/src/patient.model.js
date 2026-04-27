/*------------------------------------------------
IMPORTATION DES FONCTIONS DE CONNECTIVITE
-------------------------------------------------*/
// import { connectToDataBase, disconnectFromDatabase } from "./database.js";
// import { ObjectId } from "mongodb";
import { connectDb, closeConnection } from "./db.mongoose.js";
import { Patient } from "./model/patient.js";

/*------------------------------------------------
GLOBALE DATA
-------------------------------------------------*/
// connexion a la base de donnée 
// const db = await connectToDataBase();

// creation de la collection patients
// const patients = db.collection("patients");


/*------------------------------------------------
FUNCTION FIND
-------------------------------------------------*/
// const findPatients = async (filter = {}, projection = {}, options = {}) => {
//     try {

//         const result = await patients.find(filter, { projection })
//             .sort(options.sort || {})
//             .limit(options.limit || 0)
//             .toArray();

//         console.log(result)
//         /*--------------
//         - filter est la condition de recherche
//         - projection est le champs a afficher
//         ----------------*/

//     } catch (error) {
//         console.error(error)
//     } finally {
//         await disconnectFromDatabase();
//     }
// }

/*-------------------------------------------------
Exo 1 : Tous les patients
--------------------------------------------------*/
// findPatients();

/*-------------------------------------------------
Exo 2 : Patients a Paris
--------------------------------------------------*/
// findPatients({ city: 'Paris' });

/*-------------------------------------------------
Exo 3 : Patients avec la maladie diabetes
--------------------------------------------------*/
// findPatients({ disease: 'Diabetes' });

/*-------------------------------------------------
Exo 4 : Patients dont l’âge est supérieur à 40 ans
--------------------------------------------------*/
// findPatients({ age: { $gt: 40 } });

/*---------------------------------------------------------
Exo 5 : Show uniquement le nom et la maladie des patients
----------------------------------------------------------*/
// findPatients({}, { name: 1, disease: 1, _id: 0 });

/*--------------------------------------------------
Exo 6 : Patients dont l’âge est entre 30 et 50 ans
---------------------------------------------------*/
// findPatients({ age: { $gt: 30, $lt: 50 } });

/*-----------------------------------------------------
Exo 7 : Patients dont la facture est supérieure à 1000
------------------------------------------------------*/
// findPatients({ bill: { $gt: 1000 } });

/*-----------------------------------------------------
Exo 8 : Patients qui vivent a Paris ou Lyon
------------------------------------------------------*/
// findPatients({ city: { $in: ['Paris', 'Lyon'] } });

/*-----------------------------------------------------
Exo 9 : Patients qui ne souffrent pas de diabete
------------------------------------------------------*/
// findPatients({ disease: { $ne: 'Diabetes' } });

/*-----------------------------------------------------
Exo 10 : Patients dont le nom contient Jean
------------------------------------------------------*/
// findPatients({ name: { $regex: 'Jean', $options: 'i' } });

/*-----------------------------------------------------
Exo 11 : Patients du plus agé au plus jeune
------------------------------------------------------*/
// findPatients({}, {}, { sort: { age: -1 } });

/*-----------------------------------------------------
Exo 12 : Les 3 premiers patients
------------------------------------------------------*/
// findPatients({}, {}, { limit: 3 });

/*-----------------------------------------------------
Exo 13 : Les 2 patients avec la facture la plus élevée
------------------------------------------------------*/
// findPatients({}, {}, { sort: { bill: -1 }, limit: 2 });

/*-----------------------------------------------------
Exo 14 : Nombre  total de patients
------------------------------------------------------*/
// const countPatients = async () => {

//     const db = await connectToDataBase();
//     const patients = db.collection("patients");

//     const total = await patients.countDocuments();

//     console.log("Total patients :", total);

//     await disconnectFromDatabase();
// };


/*------------------------------------------------
FUNCTION POUR CREATION PATIENT
-------------------------------------------------*/
// const createPatient = async () => {

//     // const db = await connectToDataBase();
//     // const patients = db.collection("patients");

//     try {

//         await patients.insertMany([
//             {
//                 name: "Jean Dupont",
//                 age: 45,
//                 gender: "M",
//                 disease: "Diabetes",
//                 city: "Paris",
//                 admissionDate: new Date("2024-01-10"),
//                 bill: 1200
//             },
//             {
//                 name: "Marie Martin",
//                 age: 32,
//                 gender: "F",
//                 disease: "Malaria",
//                 city: "Lyon",
//                 admissionDate: new Date("2024-02-15"),
//                 bill: 800
//             },
//             {
//                 name: "Paul Bernard",
//                 age: 60,
//                 gender: "M",
//                 disease: "Hypertension",
//                 city: "Marseille",
//                 admissionDate: new Date("2024-03-05"),
//                 bill: 1500
//             },
//             {
//                 name: "Alice Leroy",
//                 age: 28,
//                 gender: "F",
//                 disease: "Flu",
//                 city: "Paris",
//                 admissionDate: new Date("2024-02-20"),
//                 bill: 300
//             },
//             {
//                 name: "David Moreau",
//                 age: 50,
//                 gender: "M",
//                 disease: "Diabetes",
//                 city: "Lille",
//                 admissionDate: new Date("2024-01-25"),
//                 bill: 1000
//             }
//         ])


//     } catch (error) {
//         console.error(error)
//     } finally {
//         await disconnectFromDatabase();
//     }
// }

// createPatient();

/*------------------------------------------------
FUNCTION POUR DELETE PATIENT
-------------------------------------------------*/
// const deletePatient = async () => {

//     // const db = await connectToDataBase();
//     // const patients = db.collection("patients");

//     try {

//         const delPatient = await patients.deleteOne({
//             _id: ObjectId('69b157456ca6716b1953b0d8')
//         });


//     } catch (error) {

//         console.error(error);

//     } finally {

//         await disconnectFromDatabase();

//     }
// }
// deletePatient();


/*------------------------------------------------
FUNCTION POUR UPDATE PATIENT
-------------------------------------------------*/
// const updatePatient = async () => {

//     // const db = await connectToDataBase();
//     // const patients = db.collection("patients");

//     try {

//         const result = await patients.updateOne(
//             { _id: new ObjectId("69b157456ca6716b1953b0d8") },
//             { $set: { city: "Cotonou" } }
//         );

//         console.log("Patient mis à jour :", result);

//     } catch (error) {

//         console.error(error);

//     } finally {

//         await disconnectFromDatabase();

//     }
// }
// updatePatient();

/*------------------------------------------------
FUNCTION POUR CREATION PATIENT AVEC MONGOOSE - 1
-------------------------------------------------*/
// const patient = new Patient({
//     name: "Jean Famous",
//     age: 45,
//     gender: "M",
//     disease: "Diabetes",
//     city: "Paris",
//     admissionDate: new Date("2024-01-10"),
//     bill: 1200
// });
// patient.save();

/*------------------------------------------------
FUNCTION POUR CREATION PATIENT AVEC MONGOOSE - 2
-------------------------------------------------*/
// try {
//     await Patient.create({
//         name: "Jean Dupont",
//         age: 45,
//         gender: "M",
//         disease: "Diabetes",
//         city: "Paris",
//         admissionDate: new Date("2024-01-10"),
//         bill: 1200
//     })
// } catch (error) {
//     console.error(error)
// }

// await connectDb();

// await closeConnection();

async function run() {
    await connectDb(); // Connexion à MongoDB

    const patient = new Patient({
        name: "Jean Famous",
        age: 45,
        gender: "M",
        disease: "Diabetes",
        city: "Paris",
        admissionDate: new Date("2024-01-10"),
        bill: 1200
    });

    try {
        await patient.save(); // Sauvegarde après connexion
        console.log("Patient enregistré avec succès :", patient);
    } catch (error) {
        console.error("Erreur lors de l'enregistrement du patient :", error.message);
    }

    await closeConnection(); // Fermeture de la connexion
}

// run();