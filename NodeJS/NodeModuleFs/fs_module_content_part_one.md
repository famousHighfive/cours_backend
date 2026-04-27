## Partie 1 — Introduction au module `fs` (Node.js)



## 1️⃣ Qu’est-ce que le module `fs` ?

### Explication simple

`fs` signifie **File System** (système de fichiers).

C’est un module intégré à Node.js qui permet de :

- 📖 Lire un fichier
- ✍️ Écrire dans un fichier
- 📁 Créer des dossiers
- 🗑 Supprimer des fichiers
- 🔍 Vérifier si un fichier existe

👉 En résumé :

> Le module `fs` permet à ton programme JavaScript d’interagir avec ton disque dur.

C’est une fonctionnalité essentielle en Node.js.

---

## 2️⃣ Importer le module

Certains modules sont directement intégrés dans Node.js.  
On les appelle des **modules natifs**.

Pour utiliser `fs`, on doit l’importer avec `require()` :

```js
const fs = require('fs');

console.log(typeof fs);
console.log(Object.keys(fs).length);
console.log(fs);

```

### Pourquoi voit-on souvent deux versions des méthodes ?

Si tu observes l’objet `fs` affiché dans la console, tu remarqueras quelque chose d’intéressant :

Beaucoup de méthodes existent en **deux versions** :

- `readFile`
- `readFileSync`

- `writeFile`
- `writeFileSync`

- `mkdir`
- `mkdirSync`

👉 Il y a une version **asynchrone** et une version **synchrone**.

#### Petite démonstration rapide
Créer un fichier `message.txt` pour les tests.

* Version asynchrone (juste pour observer)
 
```js
const fs = require('fs');

console.log("Avant lecture");

fs.readFile('message.txt', 'utf-8', (err, data) => {
    console.log("Lecture terminée");
});

console.log("Après lecture");
```

* Version synchrone

```js
const fs = require('fs');

console.log("Avant lecture");

const data = fs.readFileSync('message.txt', 'utf-8');

console.log("Après lecture");
```

### Petit exercice
Crée un fichier `presentation.txt` dans lequel tu ajouteras du contenu. 
Lis le fichier et affiche :

* Le contenu
* La longueur du texte

✅ Correction expliquée

```js
const fs = require('fs');

const contenu = fs.readFileSync('presentation.txt', 'utf-8');

console.log(contenu);
console.log("Longueur :", contenu.length);
```


## Partie 2 — Lecture asynchrone avec `fs.readFile()`

### 1️⃣ Rappel : synchrone vs asynchrone
Fin partie 1


### 2️⃣ Structure de `fs.readFile()`

La méthode readFile prend 3 arguments :

```js
fs.readFile(chemin, encodage, callback)
```

* `chemin` → chemin vers le fichier
* `encodage` → généralement `'utf-8'`
* `callback` → fonction exécutée une fois la lecture terminée

```js
const fs = require('fs');

console.log("Début");

fs.readFile('message.txt', 'utf-8', (err, data) => {
    console.log("Lecture terminée");
    console.log(data);
});

console.log("Fin");
```
* `err` → contient une erreur si quelque chose s’est mal passé
* `data` → contient le contenu du fichier si tout s’est bien passé

#### Gestion correcte des erreurs

```js
const fs = require('fs');

fs.readFile('message.txt', 'utf-8', (err, data) => {

    if (err) {
        console.error("Erreur lors de la lecture :", err.message);
        return;
    }

    console.log("Lecture réussie !");
    console.log(data);

});

```

Voir la gestion d'erreur avec `readFileSync`.


### 3️⃣ Exercice de réflexion — Sync ou Async ?

#### Objectif

Réfléchir et choisir la méthode la plus adaptée :

- `fs.readFileSync()`
- ou `fs.readFile()`

---

##### Contexte 1

Tu développes une petite application Node.js.

Cette application :

- Démarre un serveur
- Lit un fichier `config.json`
- Utilise ce fichier pour récupérer :
  - le port
  - le nom de l’application

Exemple de `config.json` :

```json
{
  "port": 3000,
  "appName": "MonSuperServeur"
}
```
###### Situation

Le fichier config.json est lu **une seule fois**, au démarrage de l’application.

Ensuite :

* Le serveur écoute les requêtes
* Le fichier n’est plus relu

Mettez en place le code pour résoudre se problème. Par la suite, vous aurez à justifier la méthode que vous aurez utiliée :  `readFileSync()` ou `readFile()`.

###### Solution 

```js
const fs = require('fs');
const http = require('http');

// Lecture du fichier au démarrage
const configData = fs.readFileSync('config.json', 'utf-8');
const config = JSON.parse(configData);

const server = http.createServer((req, res) => {
    res.end(`Bienvenue sur ${config.appName}`);
});

server.listen(config.port, () => {
    console.log(`${config.appName} lancé sur le port ${config.port}`);
});
```

Pourquoi c’est acceptable ici ?

* La lecture se fait une seule fois
* Elle dure quelques millisecondes
* Aucun utilisateur n’est impacté
* Le blocage ne pose pas de problème au démarrage

##### Contexte 2

Tu développes une API qui :

* Lit un fichier `data.json`
* À chaque requête utilisateur
* Pour renvoyer les données

###### Solution 

```js
const fs = require('fs');
const http = require('http');

const server = http.createServer((req, res) => {

    fs.readFile('data.json', 'utf-8', (err, data) => {

        if (err) {
            res.statusCode = 500;
            return res.end("Erreur serveur");
        }

        res.end(data);
    });

});

server.listen(3000, () => {
    console.log("Serveur lancé sur le port 3000");
});
```

Pourquoi c’est mieux ?

* La lecture ne bloque pas le serveur
* Node peut gérer d’autres requêtes pendant la lecture
* L’application reste fluide

---

## Partie 3 — Écriture de fichiers (`writeFile`, `appendFile`)

## 1️⃣ Écrire un fichier avec `writeFile`

`fs.writeFile()` permet :

> De créer un fichier ou d’écraser son contenu s’il existe déjà.

Version asynchrone :

```js
fs.writeFile(chemin, contenu, encodage, callback)
```

* `chemin` → nom du fichier
* `contenu` → texte à écrire
* `encodage` → souvent 'utf-8'
* `callback` → exécuté une fois l’écriture terminée

```js
const fs = require('fs');

fs.writeFile('note.txt', 'Bonjour Node.js !', 'utf-8', (err) => {
    if (err) {
        console.error("Erreur lors de l'écriture :", err.message);
        return;
    }
    console.log("Fichier créé avec succès !");
});
```

## 2️⃣ Ajouter du contenu à un fichier avec `fs.appendFile`

`fs.appendFile()` permet :

> D’ajouter du texte à la fin d’un fichier.  
> Si le fichier n’existe pas, il est créé automatiquement.

```js
fs.appendFile(chemin, contenu, encodage, callback)
``` 

* `chemin` → nom du fichier
* `contenu` → texte à ajouter
* `encodage` → 'utf-8' par défaut
* `callback` → fonction exécutée une fois l’ajout terminé

* Exemple concret
```js
const fs = require('fs');

fs.appendFile('journal.txt', 'Nouvelle entrée\n', 'utf-8', (err) => {

    if (err) {
        console.error("Erreur lors de l'ajout :", err.message);
        return;
    }

    console.log("Entrée ajoutée !");
});
```

* Version synchrone

```js
const fs = require('fs');

fs.appendFileSync('journal.txt', 'Nouvelle entrée\n', 'utf-8');

console.log("Entrée ajoutée (sync) !");
```
* Cas concret — Mini système de logs

```js
const fs = require('fs');

function log(message) {
    const date = new Date().toISOString();
    const ligne = `[${date}] ${message}\n`;

    fs.appendFile('logs.txt', ligne, 'utf-8', (err) => {
        if (err) console.error("Erreur log :", err.message);
    });
}

// Exemple d’utilisation
log("Utilisateur connecté");
log("Utilisateur a consulté la page /home");
```

## 🟢 Partie 4 — Manipulation des dossiers (`mkdir`, `readdir`, `rm`)


# 1️⃣ Créer un dossier avec `fs.mkdir()`

## 🧠 Explication simple

`fs.mkdir()` permet :

> De créer un nouveau dossier.

Syntaxe :

```js
fs.mkdir(chemin, options, callback)
```

Exemple simple

```js
const fs = require('fs');

fs.mkdir('documents', (err) => {

    if (err) {
        console.error("Erreur :", err.message);
        return;
    }

    console.log("Dossier créé !");
});
```

⚠️ Erreur fréquente

Si le dossier existe déjà :

```code
EEXIST: file already exists
```

✅ Solution propre : option `recursive`

```js
fs.mkdir('documents', { recursive: true }, (err) => {

    if (err) {
        console.error(err);
        return;
    }

    console.log("Dossier prêt !");
});
```

👉 Avec `recursive`: true :

* Pas d’erreur si le dossier existe
* Permet aussi de créer plusieurs niveaux


2️⃣ Lire le contenu d’un dossier avec `fs.readdir()`
Explication simple
`fs.readdir()` permet :

D’obtenir la liste des fichiers et dossiers contenus dans un dossier.

Exemple

```js
const fs = require('fs');

fs.readdir('documents', (err, files) => {

    if (err) {
        console.error("Erreur :", err.message);
        return;
    }

    console.log("Contenu du dossier :");
    console.log(files);
});
```

Résultat possible
```js
[ 'note.txt', 'todo.txt', 'image.png' ]
```

👉 files est un tableau.

3️⃣ Supprimer un fichier ou un dossier

Supprimer un fichier

```js
fs.rm('note.txt', (err) => {
    if (err) console.error(err);
    else console.log("Fichier supprimé");
});
```


Supprimer un dossier vide
```js
fs.rm('documents', (err) => {
    if (err) console.error(err);
});
```

⚠️ Supprimer un dossier non vide

Si le dossier contient des fichiers :

👉 Il faut utiliser l’option recursive

```js
fs.rm('documents', { recursive: true, force: true }, (err) => {
    if (err) console.error(err);
    else console.log("Dossier supprimé");
});
```

Explication des options

* `recursive: true` → supprime le contenu
* `force: true` → évite certaines erreurs si le dossier n’existe pas


5️⃣ Cas concret — Mini gestionnaire de dossier

Situation

Tu veux :
* Créer un dossier logs
* Vérifier son contenu
* Supprimer le dossier

✅ Solution

```js

const fs = require('fs');

fs.mkdir('logs', { recursive: true }, (err) => {

    if (err) return console.error(err);

    console.log("Dossier créé");

    fs.readdir('logs', (err, files) => {

        if (err) return console.error(err);

        console.log("Contenu :", files);

        fs.rm('logs', { recursive: true, force: true }, (err) => {
            if (err) console.error(err);
            else console.log("Dossier supprimé");
        });

    });

});
```