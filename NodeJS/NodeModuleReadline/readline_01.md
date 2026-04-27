# Cours Complet — Module `readline` (Node.js)

---

# 1️⃣ Qu’est-ce que le module `readline` ?

Le module `readline` permet de :

> Lire des entrées utilisateur depuis le terminal ligne par ligne.

Il fonctionne avec :

* `process.stdin` (entrée clavier)
* `process.stdout` (affichage terminal)

---

# 2️⃣ Importer le module

```js
const readline = require('readline');
```

---

# 3️⃣ Créer une interface readline

Avant de poser des questions, il faut créer une interface :

```js
const rl = readline.createInterface({
  input: process.stdin,
  output: process.stdout
});
```

### Explication :

| Propriété | Rôle                      |
| --------- | ------------------------- |
| input     | Ce que l’utilisateur tape |
| output    | Ce que Node affiche       |

---

# 4️⃣ Méthode principale : `rl.question()`

C’est la méthode la plus utilisée.

```js
rl.question("Quel est ton nom ? ", (answer) => {
  console.log("Bonjour", answer);
  rl.close();
});
```

---

# 5️⃣ Pourquoi `rl.close()` est important ?

Si tu ne fermes pas l’interface :

👉 Le programme ne se termine pas.

Toujours faire :

```js
rl.close();
```

---

# 6️⃣ Poser plusieurs questions (chaînage)

```js
rl.question("Nom ? ", (name) => {
  rl.question("Âge ? ", (age) => {
    console.log(`Bonjour ${name}, tu as ${age} ans`);
    rl.close();
  });
});
```

⚠️ Attention au callback hell si trop de questions.

---

# 7️⃣ Version moderne avec Promises (🔥 recommandé)

```js
const readline = require('readline');

const rl = readline.createInterface({
  input: process.stdin,
  output: process.stdout
});

function ask(question) {
  return new Promise(resolve => {
    rl.question(question, resolve);
  });
}

async function main() {
  const name = await ask("Nom ? ");
  const age = await ask("Âge ? ");

  console.log(`Salut ${name}, ${age} ans`);
  rl.close();
}

main();
```