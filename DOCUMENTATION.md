# EliteTech — Documentation du projet

## Description du projet

**EliteTech** est une boutique en ligne de vente d'accessoires électroniques
développée en PHP et MySQL, avec un design en HTML/CSS pur.
Le site est destiné à la boutique EliteTech de Lomé, Togo.

Il permet à un administrateur de gérer son catalogue de produits (accessoires
pour téléphones, chargeurs, câbles, coques…), et aux clients de consulter
les produits, filtrer par catégorie et voir les détails.

---

## Structure des fichiers

```
elitetech/
├── images/           ← Dossier pour les photos de produits
├── style.css         ← Tout le CSS du site (un seul fichier)
├── config.php        ← Connexion MySQL + protection des pages
├── header.php        ← En-tête (navbar) commun à toutes les pages
├── footer.php        ← Pied de page commun à toutes les pages
│
├── accueil.php       ← Page d'accueil avec hero et présentation
├── index.php         ← Page boutique : liste et filtres des produits
├── produit.php       ← Page détail d'un accessoire
├── a-propos.php      ← Page à propos de la boutique
│
├── login.php         ← Page de connexion
├── inscription.php   ← Page de création de compte client
├── logout.php        ← Déconnexion (redirige vers login)
│
├── admin.php         ← Espace administration complet
├── setup.php         ← Installation initiale de la base de données
│
└── DOCUMENTATION.md  ← Ce fichier
```

---

## Base de données (electronic_store)

Le site utilise la base de données **electronic_store** existante.
**Ne modifiez pas la structure des tables sans lire cette section.**

### Tables utilisées

#### `users` — Comptes utilisateurs
| Champ       | Type                    | Description              |
|-------------|-------------------------|--------------------------|
| id          | INT, clé primaire       | Identifiant unique       |
| username    | VARCHAR(100), UNIQUE    | Nom d'utilisateur        |
| password    | VARCHAR(255)            | Mot de passe hashé (PHP) |
| role        | ENUM('client','admin')  | Rôle de l'utilisateur    |
| created_at  | DATETIME                | Date de création         |

#### `categories` — Catégories de produits
| Champ | Type         | Description    |
|-------|--------------|----------------|
| id    | INT          | Identifiant    |
| name  | VARCHAR(255) | Nom de la catégorie |

#### `accessories` — Produits (accessoires)
| Champ          | Type           | Description                    |
|----------------|----------------|--------------------------------|
| id             | INT            | Identifiant                    |
| name           | VARCHAR(255)   | Nom du produit                 |
| brand          | VARCHAR(100)   | Marque                         |
| category_id    | INT (FK)       | Référence vers categories.id   |
| price          | DECIMAL(10,2)  | Prix en F CFA                  |
| stock_quantity | INT            | Quantité disponible            |
| shelf_location | VARCHAR(100)   | Emplacement en magasin         |
| version        | VARCHAR(100)   | Version du produit             |
| capacity       | VARCHAR(100)   | Capacité (ex: 128GB, 5000mAh)  |
| date_added     | DATETIME       | Date d'ajout                   |
| image_url      | TEXT           | URL ou chemin de l'image       |

#### `devices` et `device_accessory`
Ces tables existent dans la base mais ne sont pas utilisées dans cette version du site.

---

## Installation

### Pré-requis
- WAMP, XAMPP ou tout serveur Apache + PHP 7.4+ + MySQL

### Étapes

1. Copiez le dossier dans `C:/wamp64/www/elitetech/`
2. Démarrez WAMP (icône verte dans la barre des tâches)
3. Ouvrez votre navigateur : `http://localhost/elitetech/setup.php`
4. L'installation crée les tables et un compte admin
5. **Supprimez ou renommez `setup.php`** après l'installation
6. Connectez-vous sur `http://localhost/elitetech/login.php`

### Identifiants par défaut après setup
- Nom d'utilisateur : `admin`
- Mot de passe : `admin123` ← **Changez-le immédiatement !**

---

## Fonctionnalités

### Côté client (utilisateur connecté)
- Voir tous les produits avec photos, prix et stock
- Filtrer par catégorie
- Rechercher un produit par nom ou marque
- Voir le détail complet d'un produit
- Voir les produits similaires

### Côté admin (rôle = 'admin')
- Toutes les fonctionnalités client
- **Sur la page produit** : ajouter / retirer / définir le stock directement
- **Dans l'admin** : ajouter, modifier, supprimer des produits
- **Dans l'admin** : gérer les catégories
- Voir les statistiques (total produits, stock critique, valeur, utilisateurs)
- Voir un tableau de tous les produits avec filtrage stock critique

### Sécurité
- Toutes les pages (sauf login, inscription, accueil, a-propos, setup)
  nécessitent une connexion
- L'espace admin vérifie que `$_SESSION['role'] === 'admin'`
- Mots de passe hashés avec `password_hash()` (PHP natif, sécurisé)
- Requêtes préparées PDO (protection contre les injections SQL)

---

## Comment ajouter un produit

### Via l'interface admin
1. Connectez-vous avec le compte admin
2. Allez dans **Admin → Ajouter un produit**
3. Remplissez le formulaire

### Pour l'image du produit

**Option A — URL internet**
1. Trouvez une photo sur Google Images
2. Clic droit → "Copier l'adresse de l'image"
3. Collez l'URL dans le champ "URL de l'image"

**Option B — Image locale (recommandé)**
1. Prenez la photo ou téléchargez une image
2. Nommez-la simplement : `produit.jpg`
3. Copiez-la dans le dossier `images/` du site
4. Dans le formulaire, écrivez : `images/produit.jpg`

---

## Changer l'image du Hero

Il y a deux hero sur le site :
- **Accueil** → ouvrez `accueil.php`, ligne avec `src="https://images.unsplash..."`
- **Boutique** → ouvrez `index.php`, même chose

Remplacez le `src` par une URL ou un chemin local :
```
src="images/ma-photo.jpg"
```

---

## Modifier les couleurs

Ouvrez `style.css`, les couleurs sont en haut dans `:root` :
```css
:root {
    --noir:      #1a1a1a;   /* couleur principale (fond header/footer) */
    --or:        #c9a84c;   /* couleur accent dorée */
    --or-sombre: #a8872d;   /* dorée foncée (hover) */
    --rouge:     #b83232;   /* boutons supprimer / erreur */
    --vert:      #2e8b57;   /* badge en stock */
}
```

---

## Fichiers supprimés par rapport à la version précédente

| Fichier                    | Raison                                  |
|----------------------------|-----------------------------------------|
| `LISEZ-MOI.md`             | Remplacé par cette documentation        |
| `{images,produits}/`       | Dossier mal nommé (avec virgule)        |

---

## Créer un compte admin supplémentaire

1. Créez d'abord un compte via la page Inscription
2. Dans **phpMyAdmin**, allez dans la table `users`
3. Trouvez la ligne avec le username créé
4. Changez la colonne `role` de `client` à `admin`
5. Cliquez sur "Enregistrer"

---

## Technologies utilisées

| Technologie  | Usage                            |
|--------------|----------------------------------|
| PHP 7.4+     | Langage serveur                  |
| MySQL / PDO  | Base de données                  |
| HTML5        | Structure des pages              |
| CSS3         | Style (fichier style.css unique) |
| Font Awesome | Icônes (CDN)                     |

Aucun framework CSS (Bootstrap, Tailwind…), aucun JavaScript externe.
Le site fonctionne sans JavaScript côté client.
