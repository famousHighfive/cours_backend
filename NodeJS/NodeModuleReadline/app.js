/*---------------------------------------------------
APPLICATION CLI INTERACTIVE
---------------------------------------------------*/
const readline = require('readline')

/*---------------------------------------------------
INTERFACE
---------------------------------------------------*/
const rl = readline.createInterface({
    input: process.stdin,
    output: process.stdout
})

/*---------------------------------------------------
FONCTION QUI POSE LES QUESTIONS
---------------------------------------------------*/
const ask = (question) => {
    return new Promise(resolve => {
        rl.question(question, resolve)
    })
}

/*---------------------------------------------------
VERIFICATION DU FORMAT DE LA DATE
---------------------------------------------------*/
function isValidDateFormat(dateStr) {
    // Vérifie le format XX/XX/XXXX
    const regex = /^\d{2}\/\d{2}\/\d{4}$/;
    if (!regex.test(dateStr)) return false;

    const [dd, mm, yyyy] = dateStr.split("/").map(Number);

    const date = new Date(yyyy, mm - 1, dd);

    // Vérifie que la date correspond bien (évite 31/02/2000)
    return (
        date.getFullYear() === yyyy &&
        date.getMonth() === mm - 1 &&
        date.getDate() === dd
    );
}


/*---------------------------------------------------
PROGRAMMATION
---------------------------------------------------*/
async function getUserInfo() {
    // Tableau des messages
    const message = [
        "Tu es né(e) pour diriger. Avance sans douter.",
        "Ta sensibilité est ta force. Fais-en une arme.",
        "Ose créer. Le monde attend ta touche.",
        "🪐 Discipline + patience = succès assuré.",
        "🚀 Sors de ta zone. La magie est dehors.",
        "🛡 Protège tes rêves comme un trésor.",
        "Cherche la vérité. Tu es plus profond(e) que tu ne crois.",
        "Vois grand. Tu mérites le sommet.",
        "Fais le bien. Ton impact est réel."
    ];

    // NOM DE USER
    let userName = await ask("Ton nom ? ")

    // CALCUL AGE DE USER
    let userBirth;

    do {
        userBirth = await ask("Ta date de naissance (JJ/MM/AAAA) ? ");

        if (!isValidDateFormat(userBirth)) {
            console.log("❌ Format invalide. Exemple valide : 23/04/2000");
        }

    } while (!isValidDateFormat(userBirth));

    let month = userBirth.split("/")
    let realMonth = month[1] - 1
    month[1] = String(realMonth)
    let yyyy = month[2]
    let mm = month[1]
    let dd = month[0]
    let calculDat = new Date() - new Date(yyyy, mm, dd)
    let userAge = parseInt(calculDat / (1000 * 60 * 60 * 24 * 365.25))

    // CHEMIN DE VIE
    let tab = userBirth.split("").filter(item => item !== '/')
    tab = tab.map(item => Number(item))
    let userCycle = tab.reduce((sum, acc) => sum + acc, 0)
    while (userCycle >= 10) {
        userCycle = String(userCycle).split("").reduce((sum, acc) => sum + Number(acc), 0)
    }

    let userText = message[userCycle - 1]

    // USER INFORMATIONS
    const user = {
        name: userName,
        age: userAge,
        cycle: userCycle,
        msg: userText
    }

    // RESULTAT FINAL
    console.log(`
        Resultat pour ${user.name}
        Age : ${user.age}
        Chemin de vie : ${user.cycle}
        Message : ${user.msg}
        `);


    rl.close()
}
getUserInfo()


