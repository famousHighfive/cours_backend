/*---------------------------------------------------
APPLICATION DE GESTION PATIENT
---------------------------------------------------*/

/*---------------------------------------------------
IMPORT
---------------------------------------------------*/
import * as readline from 'node:readline/promises';
import fs from 'node:fs';
import { check } from './check.js';
import { createPatient } from './createPatient.js';


/*---------------------------------------------------
INTERFACE
---------------------------------------------------*/
const rl = readline.createInterface({
    input: process.stdin,
    output: process.stdout
})

/*---------------------------------------------------
QUESTIONS
---------------------------------------------------*/
const ask = async (question) => {
    const answer = await rl.question(question);
    return answer;
}

/*---------------------------------------------------
PROGRAMMATION
---------------------------------------------------*/
const managment = async () => {
    let choice;

    do {
        choice = await ask(`
        1 - Enregistrer des patients
        2 - Consulter un patient
        3 - Modifier un patient
        4 - Supprimer un patient
        5 - Rechercher un patient
        6 - Filtrer par age
        7 - Quitter

        NB : Entrer juste le numero
        `)

        if (!check(choice)) {
            console.log("❌ Format invalide. Choisir entre 1 et 7");
        }
    } while (!check(choice));

    
    /*---------------------------------------------------
    CREATION DU FICHIER PATIENTS.JSON
    ---------------------------------------------------*/
    fs.writeFile("patients.json", "", 'utf-8', (err) => {
        console.error(err); 
    })        

    /*---------------------------------------------------
    CONDITIONS
    ---------------------------------------------------*/
    switch (choice) {

        case "1":
            /*---------------------------------------------------
            CREER UN PATIENT
            ---------------------------------------------------*/
            await createPatient()

            break;
        case "2":
            break;
        case "3":
            break;
        case "4":
            break;
        case "5":
            break;
        case "6":
            break;

            /*---------------------------------------------------
            7 - QUITTER
            ---------------------------------------------------*/
            case "7":
            console.log("Interface fermée");
            rl.close()
            break;

    }

}

/*---------------------------------------------------
START APP
---------------------------------------------------*/
managment()