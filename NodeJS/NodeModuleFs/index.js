// importe le module File System de Node.js
const fs = require('fs')

// fs permet de lire, écrire, modifier des fichiers.

// creation dun fichier test.txt
// fs.writeFileSync("test.txt", "This is my test file")

// // version synchrone
// const data1 = fs.readFileSync('message.txt', 'utf-8'); // Lis le fichier complètement avant de continuer le programme.

// // version asynchrone
// const data2 = fs.readFile("test.txt", "utf-8", (err, data2) => {
//     // console.log(data2);
// })

// const data3 = fs.readFile('message.txt', 'utf-8', (err, data3) => {

//     if(err){
//         console.error("Erreur :", err.message);
//         return;
//     }
//     // console.log("Contenu :", data3);
// })

// Ecrire ou remplacer le contenu dans un fichier
// fs.writeFile("test.txt", "Ce contenu est le remplacement du fichier", "utf-8", (err) => {
//     if(err) console.error(err);
//     else console.log("Fichier crée");
// })

// ajouter du texte a la fin dun fichier; si le fichier nexiste pas il le crée
// fs.appendFile('test.txt', 'Nouvelle ligne que je viens de creer\n', 'utf-8', (err) => {
//     if(err) console.error(err);
// })

// creer un dossier
// fs.mkdir('document', {recursive: true}, (err) => {
//     if(err) console.error(err);
//     else console.log("Dossier ");  
// })

// je veux creer un fichier dans le dossier document et ecrire dedans

// fs.writeFile("document/notes.txt", "Bienvenu sur mon espace des Notes", "utf-8", (err) => {

// })

// fs.mkdir("arsene", {recursive: true}, (err) => {
//     if(err) console.error(err);
//     else console.log("Dossier bien crée");   
// })

// const d = fs.writeFile("arsene/Notes.txt", "Je suis le contenu du dossier Arsene", "utf-8", (err) => {
//     if(err) console.error(err);
//     else console.log(d); 
// })

// fs.readdir("document", (err, files) => {
//     if(err) console.error(err);
//     else console.log(files); 
// })

// fs.readdir("arsene", (err, files) => {
//     if(err) console.error(err);
//     else console.log(files);  
// })

// fs.rm("test.txt", (err) => {
//     if(err) console.error(err); 
// })

// fs.rm("document", {recursive: true, force: true}, (err) => {
//     if(err) console.error(err);
    
// })