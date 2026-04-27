const fs = require('fs')

/*---------------------------------------------------
BONUS
---------------------------------------------------*/
const logs = (msg) => {
    const date = new Date().toISOString();
    const ligne = `[${date}] Note créée : ${msg}\n`;

    fs.appendFile("logs.txt", ligne, 'utf-8', (err) => {
        if(err) console.error(err);
    })
}

/*---------------------------------------------------
1 - Verifier si le dossier notes existe
---------------------------------------------------*/
if(fs.existsSync("Notes")){
    logs("Le dossier existe déja.")
}else{
    logs("Le dossir n'existe pas.")
}

/*---------------------------------------------------
1.1 - Creer un dossier Notes
---------------------------------------------------*/
const createFile = (file) => {
    fs.mkdir(file, {recursive: true}, (err) => {
    if(err){
        logs(`
            Erreur lors de la création du dossier.
            L'erreur est : ${err}
            `)
    }else{
        logs("Dossier crée avec succès")
    }
})
}
createFile("Notes")

/*---------------------------------------------------
2 - Creer une notes
---------------------------------------------------*/
const createNote = (title, content) => {
    fs.writeFile(title, content, 'utf-8', (err) => {
        if(err){
            logs(`
                Erreur de creation de ${title} 
                L'erreur est : ${err}
                `)
        }else{
            logs(`Le fichier ${title} a été crée avec succès`)
        }
    })
}
createNote("Notes/title.txt", "Ceci est ma premiere notes !")

/*---------------------------------------------------
3 - Lire une note
---------------------------------------------------*/
const readNote = (title) => {
    fs.readFile(title, 'utf-8', (err, data) => {
        if(err){
            logs(`Erreur lors de la lecture de ${title}`)
        }else{
            logs(data)
        }
    })
}
readNote("Notes/title.txt")

/*---------------------------------------------------
4 - Ajouter du contenu
---------------------------------------------------*/
const appendToNote = (title, newContent) => {
    fs.appendFile(title, '\n'+newContent, 'utf-8', (err) => {
        if(err){
            logs("Erreur lors de l'ajout")
        }else{
            logs("Ajout effectué avec succès")
        }
    } )
}
appendToNote("Notes/title.txt", "Je suis l'ajout supplémentaire de ma note")
// appendToNote("Notes/title.txt", "Je suis le second ajout supplémentaire de ma note")
// readNote("Notes/title.txt")

/*---------------------------------------------------
5 - Lister toutes les notes
---------------------------------------------------*/
const listNotes = (file) => {
    fs.readdir(file, (err, files) => {
        if(err){
            logs("Erreur lors de la lecture des Notes")
        }else{
            logs(files)
        } 
    })
}
listNotes("Notes")

/*---------------------------------------------------
6 - Supprimer une note
---------------------------------------------------*/
const deleteNote = (title) => {
    fs.rm(title, (err) => {
        if(err){
            logs("Erreur lors de la suppression du fichier")
        }else{
            logs(`${title} supprimé avec succès`)
        }
    })
}
deleteNote("Notes/title.txt")

/*---------------------------------------------------
7 - Supprimer tout le dossier
---------------------------------------------------*/
const deleteAllNotes = (file) => {
    fs.rm(file, {recursive: true, force: true}, (err) => {
        if(err){
            logs(`Erreur lors de la suppression de ${file}`)
        }else{
            logs(`${file} supprimé avec succès`)
        }
    })
}
deleteAllNotes("Notes")

/*---------------------------------------------------
AVEC CECI JE CONTROLE L'ORDRE
---------------------------------------------------*/
// const fs = require('fs').promises;

// async function main() {
//     try {
//         await fs.mkdir("Notes", { recursive: true });

//         await fs.writeFile("Notes/title.txt", "Premiere note");

//         const data = await fs.readFile("Notes/title.txt", "utf-8");
//         console.log(data);

//         await fs.appendFile("Notes/title.txt", "\nAjout");

//         const files = await fs.readdir("Notes");
//         console.log(files);

//         await fs.rm("Notes/title.txt");

//         await fs.rm("Notes", { recursive: true, force: true });

//     } catch (err) {
//         console.error(err);
//     }
// }

// main();