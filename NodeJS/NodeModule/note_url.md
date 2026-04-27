
## Le module url

1. 📌 Pourquoi le module `url` existe
2. 🧠 L’ancienne API vs la nouvelle API
3. 🔥 La classe `URL` (moderne et recommandée)
4. 🔎 Lire les différentes parties d’une URL
5. 📦 Gérer les query parameters
6. 🛠 Modifier une URL
7. 🧪 Intégration avec `http`
8. ⚠️ Bonnes pratiques

---

# 1️⃣ Pourquoi le module `url` ?

Quand un client fait une requête :

```
http://localhost:3000/users?id=5&role=admin
```

Dans ton serveur Node :

```js
req.url
```

Tu obtiens :

```
/users?id=5&role=admin
```

👉 Mais ce n’est qu’une string.
👉 Tu dois la parser pour séparer :

* pathname → `/users`
* query → `id=5&role=admin`
* host
* protocol
* etc.

C’est là que le module `url` intervient.

---

# 2️⃣ Importer le module

```js
const url = require('url');
```

Mais ⚠️ aujourd’hui on recommande surtout d’utiliser :

```js
const { URL } = require('url');
```

Ou encore plus moderne (Node 10+) :

```js
const myUrl = new URL('http://example.com');
```

👉 La classe `URL` est maintenant **globale** dans Node moderne.

---

# 3️⃣ L’ancienne API (legacy)

Avant on utilisait :

```js
url.parse()
```

Exemple :

```js
const url = require('url');

const parsedUrl = url.parse('/users?id=5', true);
console.log(parsedUrl);
```

Le `true` signifie :
👉 Parser aussi les query params.

⚠️ Cette méthode est maintenant considérée comme legacy.
On privilégie `new URL()`.

---

# 4️⃣ 🔥 La classe moderne `URL`

Syntaxe :

```js
const myUrl = new URL(input, base);
```

Important :

Si l’URL n’est pas complète, il faut une base.

---

## 🟢 Exemple complet

```js
const myUrl = new URL('http://localhost:3000/users?id=5&role=admin');
```

---

# 5️⃣ Propriétés disponibles

Voici tout ce que tu peux obtenir :

```js
myUrl.href        // URL complète
myUrl.protocol    // "http:"
myUrl.hostname    // "localhost"
myUrl.port        // "3000"
myUrl.pathname    // "/users"
myUrl.search      // "?id=5&role=admin"
myUrl.hash        // "#section"
myUrl.origin      // "http://localhost:3000"
```

---

# 6️⃣ 🔎 Gérer les Query Parameters

C’est la partie la plus importante.

```js
myUrl.searchParams
```

C’est un objet spécial : `URLSearchParams`.

---

## 🟢 Lire un paramètre

```js
myUrl.searchParams.get('id'); // "5"
```

---

## 🟢 Lire tous les paramètres

```js
myUrl.searchParams.forEach((value, key) => {
  console.log(key, value);
});
```

---

## 🟢 Vérifier si un param existe

```js
myUrl.searchParams.has('role');
```

---

## 🟢 Ajouter un param

```js
myUrl.searchParams.append('page', '2');
```

---

## 🟢 Modifier un param

```js
myUrl.searchParams.set('id', '10');
```

---

## 🟢 Supprimer un param

```js
myUrl.searchParams.delete('role');
```

---

# 7️⃣ Modifier une URL dynamiquement

```js
const myUrl = new URL('http://localhost:3000');

myUrl.pathname = '/products';
myUrl.searchParams.set('category', 'tech');

console.log(myUrl.toString());
```

Résultat :

```
http://localhost:3000/products?category=tech
```

🔥 Très puissant pour construire des URLs propres.

---

# 8️⃣ Utiliser le module url avec http

C’est là que ça devient intéressant.

```js
const http = require('http');

const server = http.createServer((req, res) => {

  const myUrl = new URL(req.url, `http://${req.headers.host}`);

  if (myUrl.pathname === '/users') {

    const id = myUrl.searchParams.get('id');

    res.writeHead(200, {'Content-Type': 'application/json'});
    res.end(JSON.stringify({ userId: id }));
  }

});

server.listen(3000);
```

🔥 Là tu fais du routing manuel comme Express.

---

# 9️⃣ URLSearchParams seul

Tu peux aussi l’utiliser indépendamment :

```js
const params = new URLSearchParams('name=John&age=25');

console.log(params.get('name'));
```

---

# 🔟 Différence entre req.url et URL()

| req.url      | URL()           |
| ------------ | --------------- |
| String brute | Objet structuré |
| Non parsée   | Parsée          |
| Peu pratique | Très puissant   |

---

# 1️⃣1️⃣ Cas avancés

## 🔹 Encoder une URL

```js
encodeURIComponent('hello world');
```

## 🔹 Décoder

```js
decodeURIComponent('%20');
```

---

# 1️⃣2️⃣ Résumé des méthodes importantes

### Classe `URL`

* `new URL()`
* `.href`
* `.protocol`
* `.hostname`
* `.port`
* `.pathname`
* `.search`
* `.hash`
* `.origin`
* `.toString()`

### Objet `URLSearchParams`

* `.get()`
* `.set()`
* `.append()`
* `.delete()`
* `.has()`
* `.forEach()`

---

# 🎯 Pourquoi c’est important pour toi ?

Si tu construis :

* Une API REST pure Node
* Un micro-framework
* Un routeur personnalisé
* Un proxy
* Un système multi-tenant

Le module `url` devient fondamental.

---