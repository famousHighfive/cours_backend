
# 🧪 Fiche de TP (Compétences dynamiques avec checkbox)

## 1️⃣ Objectif

Créer un générateur de CV **tout-en-un** avec :

* Formulaire complet
* Saisie des compétences **une par une** avec bouton “Ajouter”
* Chaque compétence ajoutée apparaît **comme checkbox** en dessous
* Validation des champs et affichage du CV final

---

## 2️⃣ Structure

```text
index.php      ← Tout en un (formulaire + traitement + affichage)
style.css      ← Pour le style
```

---

## 3️⃣ Fonctionnement

### 1. Première visite

* Formulaire vide
* Compétences = aucune

### 2. Ajouter une compétence

* L’utilisateur écrit une compétence dans **input + bouton “Ajouter”**
* Soumission partielle (POST)
* PHP ajoute cette compétence à un **tableau de compétences**
* Affiche **une checkbox pour chaque compétence ajoutée**

### 3. Remplir le reste du formulaire

* Nom, email, âge, genre, bio, niveau académique, université, projets, niveau développeur
* Les compétences déjà ajoutées restent visibles et sélectionnables

### 4. Soumettre le CV

* Validation des champs obligatoires
* Affichage du CV complet avec toutes les informations et compétences choisies

---

## 4️⃣ Champs du formulaire

### Informations personnelles

* Nom, Email, Âge, Genre (radio)

### Compétences dynamiques

* Input texte + bouton “Ajouter”
* Liste de checkbox **mise à jour dynamiquement** après chaque ajout

### Niveau développeur

* Select : Junior / Intermédiaire / Senior

### Parcours académique

* Niveau académique (select)
* Université actuelle (input)

### Projets

* Textarea

### Bio

* Textarea

---

## 5️⃣ Traitement PHP

### 5.1 Compétences

* Vérifier si **bouton “Ajouter compétence”** est cliqué
* Récupérer le tableau existant `$skills` via `$_POST['skills'] ?? []`
* Ajouter la nouvelle compétence à ce tableau
* Réafficher le formulaire avec **checkbox pré-remplies**

### 5.2 Soumission finale

* Vérifier tous les champs obligatoires
* Nettoyer et sécuriser les données (`htmlspecialchars`, `trim`)
* Construire le tableau `$cv`
* Afficher le CV complet

---

## 6️⃣ Logique PHP

```php
if (isset($_POST['add_skill'])) {
    // Ajouter compétence au tableau existant
} elseif (isset($_POST['submit_cv'])) {
    // Valider tous les champs
    // Construire le CV
}
```

* `$_POST['skills']` contient **toutes les compétences déjà ajoutées**
* `$_POST['new_skill']` contient **la compétence à ajouter**

---

## 7️⃣ Affichage dynamique

* **Checkbox pour chaque compétence ajoutée**
* **Maintien des valeurs précédentes** (UX friendly)

---

## 8️⃣ Bonus

* Désactiver le bouton “Ajouter” si le champ compétence est vide
* Ajouter un compteur de compétences
* Ajouter un message si compétence déjà existante

---

## 9️⃣ Critères d’évaluation

| Critère                        | Points |
| ------------------------------ | ------ |
| Compétences dynamiques ✅       | ⭐⭐⭐    |
| Validation des champs          | ⭐⭐⭐    |
| Tableaux associatifs & boucles | ⭐⭐⭐    |
| Affichage CV                   | ⭐⭐⭐    |
| UX (pré-remplissage, checkbox) | ⭐⭐⭐    |
| Bonus (messages, compteur)     | ⭐⭐     |

---
