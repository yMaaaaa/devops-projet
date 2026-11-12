# Ludik & Serious — architecture MVC + DAO

Petit réseau de discussion (posts, commentaires, recherche, historique, profil) en **PHP natif**, sans framework,
organisé selon le modèle **MVC** (Modèle - Vue - Contrôleur) avec une couche **DAO** (Data Access Object)
pour tout l'accès à la base de données.

## Structure du projet

```
devops-projet-thomas/
├── config/
│   └── env.php                 # Paramètres de l'environnement (moteur de BDD, identifiants…)
├── core/                       # Classes techniques communes
│   ├── Database.php            # Connexion PDO unique (singleton) : SQLite, MySQL ou mémoire
│   ├── MemoryDatabase.php      # Fausse base en mémoire (mode démo / secours sans pdo_sqlite)
│   ├── Router.php              # Associe une URL + méthode HTTP à une action de contrôleur
│   ├── Controller.php          # Contrôleur de base : render, redirect, requireLogin, CSRF, flash
│   ├── Session.php             # Démarrage / destruction de la session
│   └── helpers.php             # Fonctions pour les vues : e(), url(), asset(), formatDate()…
├── models/                     # ENTITÉS : de simples objets métier, sans SQL
│   ├── User.php
│   ├── Post.php
│   ├── Comment.php
│   └── HistoryEntry.php
├── dao/                        # DAO : le SEUL endroit où l'on écrit du SQL
│   ├── DAO.php                 # Classe mère (récupère la connexion)
│   ├── UserDAO.php
│   ├── PostDAO.php
│   ├── CommentDAO.php
│   └── HistoryDAO.php
├── controllers/                # Reçoivent la requête, appellent les DAO, choisissent la vue
│   ├── HomeController.php
│   ├── AuthController.php
│   ├── PostController.php
│   ├── SearchController.php
│   ├── HistoryController.php
│   ├── ProfileController.php
│   └── ErrorController.php
├── views/                      # Uniquement de l'affichage HTML
│   ├── partials/               # head.php, header.php (navigation), footer.php
│   ├── home/index.php
│   ├── auth/login.php
│   ├── posts/index.php
│   ├── search/index.php
│   ├── history/index.php
│   ├── profile/edit.php
│   └── errors/404.php
├── public/                     # Seul dossier qui devrait être exposé sur le web
│   ├── index.php               # Point d'entrée unique (front controller) + déclaration des routes
│   ├── .htaccess               # Réécriture d'URL pour Apache (WampServer)
│   └── assets/                 # css/, js/, img/
├── sql/
│   ├── database.sql            # Création de la base MySQL + données de démo
│   └── extension_xss.sql       # Script du TP XSS (base « bibliotheque »), conservé tel quel
├── storage/                    # Fichier SQLite (créé automatiquement)
└── index.php                   # Redirige vers public/
```

## Le principe MVC + DAO

```
Navigateur ──► public/index.php ──► Router ──► Contrôleur ──► DAO ──► Base de données
                                                   │            │
                                                   │            └─► renvoie des objets du Modèle (Post, User…)
                                                   ▼
                                                  Vue (HTML) ◄── reçoit les objets déjà préparés
```

| Couche | Dossier | Rôle | Exemple |
|---|---|---|---|
| **Modèle** (entité) | `models/` | Représente une donnée métier, avec ses getters. Ne sait rien de la base ni de l'affichage. | `Post`, `User` |
| **DAO** | `dao/` | Lit et écrit en base (requêtes SQL préparées via PDO) et transforme chaque ligne en objet du modèle. | `PostDAO::findRecent()` renvoie un tableau de `Post` |
| **Contrôleur** | `controllers/` | Reçoit la requête, vérifie les droits / le CSRF, valide les champs, appelle les DAO, choisit la vue. | `PostController::store()` |
| **Vue** | `views/` | Affiche les données reçues. Aucune requête SQL, aucune logique métier. | `views/posts/index.php` |
| **Routeur** | `core/Router.php` | Fait le lien entre une URL et une méthode de contrôleur. | `GET /posts` → `PostController::index()` |

### Pourquoi un DAO en plus du modèle ?

Dans l'exemple mvc-app, `ProductModelDAO` mélange les deux rôles dans `models/`. Ici on les sépare :

- **l'entité** (`models/Post.php`) décrit *ce qu'est* un post ;
- **le DAO** (`dao/PostDAO.php`) sait *comment* le lire ou l'enregistrer.

Conséquences :

- tout le SQL est rangé au même endroit : changer de moteur (SQLite → MySQL) ou corriger une requête ne touche que `dao/` ;
- les contrôleurs et les vues manipulent des objets (`$post->getTitle()`) et non des tableaux SQL (`$post['title']`) ;
- un DAO peut recevoir une autre connexion dans son constructeur (`new PostDAO($pdoDeTest)`), ce qui facilite les tests.

Exemple, publication d'un post dans `PostController::store()` :

```php
$this->postDAO->insert(new Post($this->currentUserId(), $title, $content));
```

### Namespaces

| Namespace | Classes |
|---|---|
| `App\Core` | `Router`, `Controller`, `Database`, `Session`, `MemoryPDO` |
| `App\Models` | `User`, `Post`, `Comment`, `HistoryEntry` |
| `App\Dao` | `DAO`, `UserDAO`, `PostDAO`, `CommentDAO`, `HistoryDAO` |
| `App\Controllers` | `HomeController`, `AuthController`, `PostController`, … |

Comme dans mvc-app : `use` crée un raccourci vers le nom complet d'une classe, `require_once` charge réellement le fichier
(pas d'autoloader Composer).

## Routes

| Méthode | URL | Contrôleur → action | Connexion requise |
|---|---|---|---|
| GET | `/` | `HomeController::index` | non |
| GET / POST | `/login` | `AuthController::showLogin` / `login` | non |
| GET | `/logout` | `AuthController::logout` | non |
| GET / POST | `/posts` | `PostController::index` / `store` | oui |
| GET | `/search?q=…` | `SearchController::index` | non |
| GET | `/history` | `HistoryController::index` | oui |
| GET / POST | `/profile` | `ProfileController::edit` / `update` | oui |

Les URL sont générées dans les vues avec `url('/posts')` : elles fonctionnent que le site soit servi
depuis `/`, `/public` ou un sous-dossier de Wamp.

## Base de données

Le moteur se choisit dans `config/env.php` (ou par variable d'environnement `DB_DRIVER`) :

- `sqlite` (par défaut) : rien à installer, le fichier `storage/ludik_serious.sqlite` est créé avec les tables et les données de démo au premier lancement ;
- `mysql` : importer `sql/database.sql` dans phpMyAdmin puis renseigner les identifiants dans `config/env.php` ;
- `memory` : base factice réinitialisée à chaque requête (démo uniquement). Elle est aussi utilisée automatiquement si l'extension `pdo_sqlite` est absente.

Compte de démo : **demo / demo123**.

## Lancement

### Serveur PHP intégré (recommandé)

```bash
php -S localhost:8000 -t public
```

Puis ouvrir http://localhost:8000

Variante identique à mvc-app (serveur lancé à la racine du projet) :

```bash
php -S localhost:8000
```

Puis ouvrir http://localhost:8000 (redirection automatique vers http://localhost:8000/public/).

### WampServer

1. Copier le dossier dans `www/`.
2. Vérifier que le module Apache `rewrite_module` est activé (icône Wamp → Apache → Modules).
3. Ouvrir http://localhost/devops-projet-thomas/ (redirection vers `public/`).

Idéalement, créer un VirtualHost dont la racine est le dossier `public/` : le code source n'est alors plus accessible depuis le navigateur.
Sinon, le `.htaccess` racine bloque l'accès direct à `config/`, `core/`, `dao/`, `storage/`…

## Sécurité conservée

- Requêtes préparées partout (protection injection SQL).
- Échappement systématique dans les vues avec `e()` (protection XSS).
- Jeton CSRF sur tous les formulaires POST.
- Mots de passe hachés (`password_hash` / `password_verify`), régénération de l'ID de session à la connexion.
- Cookie de session `HttpOnly` + `SameSite=Lax`.
- Le champ « site web » du profil n'accepte que des liens `http://` ou `https://`.
