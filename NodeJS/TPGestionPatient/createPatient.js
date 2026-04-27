export const createPatient = async () => {

    name = await ask("Entrer votre nom : ");
    surname = await ask("Entrer votre prenom : ");
    age = await ask("Entrer votre age");
    sex = await ask("Entrer votre sexe");
    sickness = await ask("Ecrivez la maladie : ");

    const patient = {
        "id": Date.now(),
        "nom": name,
        "prenom": surname,
        "age": age,
        "sexe": sex,
        "maladie": sickness,
    }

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