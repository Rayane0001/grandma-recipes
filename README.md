# 📖 Les Recettes de Mamygraine
> **Par Rousseau Rayane - Groupe A2**

Bienvenue dans l'application **Les Recettes de Mamygraine**, un projet conçu pour gérer vos recettes favorites de manière simple et intuitive. Ce projet est développé en utilisant **Laravel** et repose sur les principes modernes de développement web.

---

### Aperçu du site

Voici un aperçu de l'application **Les Recettes de Mamygraine** :

#### Page d'accueil
![Page d'accueil](projet-fil-rouge/images/mamylens.png)

#### Page recettes
![Page recettes](projet-fil-rouge/images/recettes.png)

**Note** : Ajoutez vos images dans le répertoire `images` à la racine du projet pour qu'elles soient correctement référencées dans le README.

## ✨ Versions

### Version **v1.1** :

👉 [Lien vers le tag v1.1](https://gitlab.univ-artois.fr/projet-web-rr/les-recettes-de-mamygraine/-/tags/v1.1)

---

### Version **v1.2** :

👉 [Lien vers le tag v1.2](https://gitlab.univ-artois.fr/projet-web-rr/les-recettes-de-mamygraine/-/tags/v1.2)

---

### Version **v1.3** :

👉 [Lien vers le tag v1.3](https://gitlab.univ-artois.fr/projet-web-rr/les-recettes-de-mamygraine/-/tags/v1.3)

---

## ✨ Version **v1.4** :

👉 [Lien vers le tag v1.4](https://gitlab.univ-artois.fr/projet-web-rr/les-recettes-de-mamygraine/-/tags/v1.4)

## 🛠️ Configuration et Installation

### Prérequis
- **PHP >= 8.1**
- **Composer**
- **Node.js** et **npm**

### Étapes pour démarrer le projet

1. **Clonez le projet**
   ```bash
   git clone https://gitlab.univ-artois.fr/projet-web-rr/les-recettes-de-mamygraine.git
   cd les-recettes-de-mamygraine
   ```

2. **Installez les dépendances PHP avec Composer**
   ```bash
   composer install
   ```

3. **Installez les dépendances JavaScript avec npm**
   ```bash
   npm install
   ```

4. **Configurez votre environnement**
- Dupliquez le fichier `.env.example` et renommez-le en `.env`.
   ```bash
    cp .env.example .env
   ```


5. **Générez la clé d'application Laravel**
   ```bash
   php artisan key:generate
   ```

6. **Exécutez les migrations et seeders**
   ```bash
   php artisan migrate --seed
   ```

7. **Lancez le serveur local**
   ```bash
   php artisan serve
   ```

8. **Compilez les assets Frontend**
    ```bash
    npm run dev
    ```

---

## 🚀 Démarrage rapide

- Une fois le serveur lancé, accédez à l'application via [http://127.0.0.1:8000](http://127.0.0.1:8000).
- Pour accéder aux fonctionnalités protégées, créez un compte ou connectez-vous via le formulaire d'authentification.

---

## 📁 Structure du projet

Voici un aperçu de la structure principale du projet Laravel :

```
├── app/                # Contient la logique métier (MVC)
├── resources/          # Contient les vues (Blade) et assets frontend
├── routes/             # Contient les fichiers de routage (web.php)
├── database/           # Contient les migrations, seeders, factories
├── public/             # Contient les fichiers accessibles publiquement
├── .env                # Fichier de configuration d'environnement
```

---

## 🧩 Fonctionnalités clés

- **Gestion des recettes** : Ajout, modification, suppression, affichage.
- **Catégorisation des recettes** : Recherche et filtrage par catégorie.
- **Interface utilisateur moderne** : Conçue avec TailwindCSS pour une expérience fluide.
- **Sécurité** : Gestion des utilisateurs avec validation, connexion et permissions.
- **Performances** : Optimisation des assets avec Laravel Mix.

### Accès Administrateur

L'accès est variable en fonction du rôle. Vous pouvez accéder à un utilisateur admin avec les informations suivantes :

- **Email** : `robert.duchmol@domain.fr`
- **Mot de passe** : `GrosSecret`
-
---

## 📚 Documentation Laravel

Pour toute question concernant le framework Laravel, consultez la [documentation officielle](https://laravel.com/docs).
