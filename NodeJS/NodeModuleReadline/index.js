const readline = require('readline')

/*---------------------------------------------------
CREATION D'UNE INTERFACE
---------------------------------------------------*/
const rl = readline.createInterface({
    input: process.stdin,
    output: process.stdout
})

/*---------------------------------------------------
QUESTION
---------------------------------------------------*/
// rl.question("Hello, what is your name ?", (userName) => {
//     console.log(`hello ${userName}, how are doing today ?`);
//     rl.close()
// })

const ask = (question) => {
    return new Promise(resolve => {
        rl.question(question, resolve)
    })
}

async function main(){
    const name = await ask("Ton nom")
    const age = await ask("Ton age")

    console.log(`Salut ${name}, ${age} ans`);
    rl.close()
}
// main()