# 🌐 CORS — Comprendre le problème

## Situation classique

Tu as :

**Frontend**

```
http://localhost:5173
```

(Vue avec Vite)

**Backend**

```
http://localhost:3000
```

(Node / Express)

Le frontend veut appeler l'API :

```js
fetch("http://localhost:3000/products")
```

Mais le navigateur bloque la requête et affiche :

```
Access to fetch at 'http://localhost:3000'
from origin 'http://localhost:5173'
has been blocked by CORS policy
```

---

# 🧠 Pourquoi le navigateur bloque ?

Pour des **raisons de sécurité**.

Les navigateurs appliquent une règle appelée :

## Same-Origin Policy

Un site web ne peut **pas accéder aux ressources d’un autre domaine** sans autorisation.

Une **origin** est définie par :

```
PROTOCOLE + DOMAINE + PORT
```

Exemple :

| URL                                            | Origin |
| ---------------------------------------------- | ------ |
| [http://localhost:5173](http://localhost:5173) | A      |
| [http://localhost:3000](http://localhost:3000) | B      |
| [https://google.com](https://google.com)       | C      |

Même domaine mais **port différent = origin différente**.

---

# 🎯 Exemple concret

Imagine :

Tu es connecté à :

```
https://ma-banque.com
```

Un site malveillant pourrait essayer :

```js
fetch("https://ma-banque.com/api/account")
```

Et récupérer :

* ton solde
* ton historique

👉 Le navigateur bloque cela par défaut.

---

# 📦 CORS signifie quoi ?

CORS =

**Cross Origin Resource Sharing**

C'est un **mécanisme qui permet à un serveur d'autoriser certains domaines**.

---

# 🔄 Comment fonctionne CORS

Quand le frontend fait une requête :

```
http://localhost:5173 → http://localhost:3000
```

Le navigateur envoie :

```
Origin: http://localhost:5173
```

Le serveur peut répondre :

```
Access-Control-Allow-Origin: http://localhost:5173
```

Alors le navigateur autorise la réponse.

---

# 🧾 Exemple d'entête HTTP

Réponse serveur :

```
Access-Control-Allow-Origin: *
```

`*` signifie :

👉 tout le monde peut accéder.

---

# 🛠 Exemple avec Express

Installer le middleware :

```bash
npm install cors
```

---

## Code simple

```js
const express = require('express')
const cors = require('cors')

const app = express()

app.use(cors())

app.get('/products', (req, res) => {
  res.json([{ name: "Produit 1" }])
})

app.listen(3000)
```

Maintenant Vue peut appeler l'API.

---

# 🔒 Configuration plus sécurisée

Autoriser seulement ton frontend :

```js
app.use(cors({
  origin: 'http://localhost:5173'
}))
```

---

# 📡 Ce que le serveur renvoie

```
Access-Control-Allow-Origin: http://localhost:5173
```


---

# 🧠 Récapitulatif 

| Concept                     | Explication                         |
| --------------------------- | ----------------------------------- |
| Origin                      | protocole + domaine + port          |
| Same-Origin Policy          | règle de sécurité navigateur        |
| CORS                        | autorisation d'accès entre origines |
| Access-Control-Allow-Origin | autorisation envoyée par le serveur |
| Preflight request           | requête OPTIONS de vérification     |

---

# ⚠️ Très important à comprendre

CORS est **une sécurité du navigateur**, pas du serveur.

Donc :

* Postman fonctionne même si CORS est bloqué
* Node peut appeler n'importe quelle API
* seul le **navigateur applique CORS**

---