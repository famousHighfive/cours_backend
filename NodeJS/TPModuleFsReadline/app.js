/*---------------------------------------------------
APPLICATION NOTE MANAGER
---------------------------------------------------*/
const readline = require('readline')
const fs = require('fs')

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
const ask = (question) => {
    return new Promise(resolve => {
        rl.question(question, resolve)
    })
}

/*---------------------------------------------------
VERIFICATION DE L'ENTREE
---------------------------------------------------*/
function check(choice) {
    return /^[1-7]$/.test(choice);
}

/*---------------------------------------------------
PROGRAMMATION
---------------------------------------------------*/
const manager = async () => {
    let userChoice;

    do {
        userChoice = await ask(`
        1 - Liste des notes
        2 - Lire une note
        3 - Créer une note
        4 - Editer une note
        5 - Supprimer une note
        6 - Créer un dossier
        7 - Quitter

        NB : Entrer juste le numero
        `)

        if (!check(userChoice)) {
            console.log("❌ Format invalide. Choisir entre 1 et 7");
        }
    } while (!check(userChoice));

    switch (userChoice) {

        case "1":
            // Liste des notes
            const listNotes = async () => {
                const folder = await ask("Entrer le nom du dossier des notes : ");
                fs.readdir(folder, (err, files) => {
                    if (err) {
                        console.log("Erreur lors de la lecture des notes :", err.message);
                    } else {
                        console.log("Notes disponibles :", files);
                    }
                });
            }
            await listNotes();
            break;
        case "2":
            // Lire une note
            const readNote = async () => {
                const filename = await ask("Entrer le nom du fichier a lire : ");
                fs.readFile(filename, 'utf-8', (err, data) => {
                    if (err) {
                        console.log("❌ Erreur lors de la lecture :", err.message);
                    } else {
                        console.log("📄 Contenu :", data);
                    }
                });
            }
            await readNote();
            break;
        case "3":
            // Creer une note          
            const createNote = async () => {

                title = await ask("Entrer le nom du fichier a créer : ")
                content = await ask("Entrer le contenu du fichier : ")

                fs.writeFile(title, content, 'utf-8', (err) => {
                    if (err) {
                        console.log(`
                            Erreur de creation de ${title} 
                            L'erreur est : ${err}
                            `)
                    } else {
                        console.log(`Le fichier ${title} a été crée avec succès`)
                    }
                })
            }
            
            await createNote()
            break;
        case "4":
            // Editer une note
            const appendToNote = async () => {
                let title = await ask("Le nom du fichier a éditer : ")
                let newContent = await ask("Ajoute le nouveau contenu : ")
                fs.appendFile(title, '\n'+newContent, 'utf-8', (err) => {
                    if(err){
                        console.log("Erreur lors de l'ajout")
                    }else{
                        console.log("Ajout effectué avec succès")
                    }
                } )
            }
            await appendToNote()
            break;
        case "5":
            // Supprimer une note
            const deleteNote = async () => {
                let delTitle = await ask("Entrer le nom du fichier a supprimer : ")
                fs.rm(delTitle, (err) => {
                    if(err){
                        console.log("Erreur lors de la suppression du fichier")
                    }else{
                        console.log(`${delTitle} supprimé avec succès`)
                    }
                })
            }
            await deleteNote()
            break;
        case "6":
            // Creer un dossier

            const createFile = async () => {
                let file = await ask("Entrer le nom du dossier a créer : ")
                fs.mkdir(file, {recursive: true}, (err) => {
                if(err){
                    console.log(`
                        Erreur lors de la création du dossier.
                        L'erreur est : ${err}
                        `)
                }else{
                    console.log("Dossier crée avec succès")
                }
            })
            }
            createFile()
            break;
        case "7":
            // Quitter
            console.log("Interface fermée");
            rl.close()
            break;
    
        }

}
/*---------------------------------------------------
START APP
---------------------------------------------------*/
manager()