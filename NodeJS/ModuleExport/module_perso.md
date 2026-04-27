# 📦 1️⃣ C’est quoi un module en Node.js ?

Un module est simplement :

> Un fichier JavaScript qui exporte du code pour être utilisé ailleurs.

En Node.js :

* Chaque fichier = un module
* Rien n’est global par défaut
* On doit exporter ce qu’on veut partager

---

# 🧱 2️⃣ CommonJS (Système historique de Node)

C’est le système par défaut de Node.js.

Il utilise :

```js
require()
module.exports
```

---

## 📌 2.1 Créer un module simple (CommonJS)

### 📁 Structure

```bash
project/
 ├── app.js
 └── math.js
```

---

### 🔹 math.js

```js
function add(a, b) {
  return a + b;
}

function multiply(a, b) {
  return a * b;
}

module.exports = {
  add,
  multiply
};
```

---

### 🔹 app.js

```js
const math = require('./math');

console.log(math.add(2, 3));
console.log(math.multiply(4, 5));
```

---

# 📌 2.2 Différentes façons d’exporter

---

## 🔹 Export unique

```js
function greet(name) {
  return "Bonjour " + name;
}

module.exports = greet;
```

Import :

```js
const greet = require('./greet');
```

---

## 🔹 Export multiple avec exports

```js
exports.add = (a, b) => a + b;
exports.sub = (a, b) => a - b;
```

⚠️ Important :

```js
exports = {} ❌
```

Ne fonctionne pas.

Toujours utiliser :

```js
module.exports
```

---

# ⚙️ 3️⃣ ES Modules (Système moderne)

ES Modules utilisent :

```js
import
export
```

---

## 📌 3.1 Activer ES Modules

Dans `package.json` :

```json
{
  "type": "module"
}
```

Ou utiliser l’extension `.mjs`.

---

# 📌 3.2 Créer un module ES

### 📁 Structure

```bash
project/
 ├── app.js
 └── math.js
```

---

### 🔹 math.js

```js
export function add(a, b) {
  return a + b;
}

export function multiply(a, b) {
  return a * b;
}
```

---

### 🔹 app.js

```js
import { add, multiply } from './math.js';

console.log(add(2, 3));
```

⚠️ En ES Modules :
Tu dois préciser l’extension `.js`

---

# 📌 3.3 Export par défaut

```js
export default function greet(name) {
  return "Bonjour " + name;
}
```

Import :

```js
import greet from './greet.js';
```

---

# 📌 3.4 Export multiple + default

```js
export function add() {}
export function sub() {}

export default function multiply() {}
```

---

# 🔍 4️⃣ Différences CommonJS vs ES Modules

| CommonJS       | ES Modules  |
| -------------- | ----------- |
| require()      | import      |
| module.exports | export      |
| Synchrone      | Statique    |
| Ancien système | Standard JS |
| Flexible       | Plus strict |
