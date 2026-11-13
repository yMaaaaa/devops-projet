# 💡 Ludik Serious

Application web de **centralisation des idées des employés** d'une entreprise créative :
chaque utilisateur publie des posts (idées), les commente et consulte les projets de l'équipe.

Stack : **PHP 8.2+ natif** (sans framework) · **MySQL / MariaDB** via **PDO** · autoload **Composer** (PSR-4).

---

## Architecture MVC / DAO

```
Navigateur
    │  HTTP
    ▼
index.php ──► public/index.php ──► Router ──► Controller ──► DAO ──► MySQL
 (racine)      (front controller)   (routes)     │    ▲        │  (PDO)
                                                 │    └────────┘ renvoie des Modèles (entités)
                                                 ▼
                                               View  ──► HTML
```

| Couche | Dossier | Rôle | Ne doit PAS |
|---|---|---|---|
| **Model** | `src/Model/` | Entités métier (`User`, `Projet`, `Post`, `Commentaire`) + règles métier simples (`Post::isEditableBy()`, `User::checkPassword()`), enum `Role`. | Contenir du SQL ou du HTML. |
| **DAO** | `src/DAO/` | Accès aux données : requêtes SQL, conversion ligne SQL ⇄ objet (`hydrate()` / `toRow()`). Un DAO par table. | Connaître HTTP, la session ou les vues. |
| **View** | `views/` | Templates PHP qui affichent les données reçues (toujours échappées avec `e()`). | Requêter la base ou modifier des données. |
| **Controller** | `src/Controller/` | Reçoit la requête, vérifie les droits/CSRF, valide les saisies, appelle les DAO puis choisit la vue ou la redirection. | Écrire du SQL. |
| **Core** | `src/Core/` | Socle technique : `Router`, `View`, `Database` (singleton PDO), `Session`, `Auth`, `Env`, `Controller` de base. | — |

### Le pattern DAO

```
DAOInterface            findById() · findAll() · save() · delete()
    ▲
AbstractDAO             implémentation générique + helpers (fetchAll, fetchOne, execute…)
    ▲                   méthodes abstraites : getTable(), getEntityClass(), hydrate(), insert(), update()
    ├── UserDAO         + findByLogin("nom.prenom"), findByNomPrenom(), emailExists(), findByProjet()
    ├── ProjetDAO
    ├── PostDAO         + search(mot-clé, projet, tri), findByUser(), countByProjet(), delete() avec ses commentaires
    └── CommentaireDAO  + findByPost()
```

- `save()` fait un `INSERT` si l'entité n'a pas d'id, sinon un `UPDATE`.
- Toutes les requêtes sont **préparées** (protection contre l'injection SQL).
- La connexion PDO peut être **injectée** dans le constructeur d'un DAO (utile pour les tests), sinon elle est récupérée à la demande via `Database::getConnection()`.

### Arborescence

```
├── index.php               point d'entrée racine (php -S localhost:8000 index.php)
├── config/
│   ├── config.php          configuration (lue depuis .env)
│   └── routes.php          table de routage URL → Contrôleur::action
├── database/
│   ├── schema.sql          création de la base ludik_serious
│   └── seed.sql            données de test
├── public/                 seul dossier servi au navigateur
│   ├── index.php           front controller
│   └── assets/css/app.css
├── src/
│   ├── Core/               Router, View, Database, Session, Auth, Env, Controller
│   ├── Model/              Entity, User, Projet, Post, Commentaire, Enum/Role
│   ├── DAO/                DAOInterface, AbstractDAO, *DAO
│   ├── Controller/         Home, Auth, Post, Commentaire, Projet
│   └── helpers.php         e(), url(), csrf_field(), format_date()
└── views/
    ├── layout/ partials/
    └── home/ auth/ posts/ projets/ errors/
```

### Modèle de données

```
        ┌──────────── 1───n ───────────┐
        │                              ▼
projet 1───n user 1───n post      (post.projet : chaque post est rattaché à un projet)
               │          │ 1
               │ 1        │
               n          n
             commentaire ─┘
```

> Base créée avant l'ajout de `post.projet` ? Exécuter une fois
> `database/migrations/001_post_projet.sql` (les posts existants sont rattachés au projet de leur auteur).

---

## Installation

Prérequis : PHP ≥ 8.2 avec `pdo_mysql`, Composer, MySQL 8 ou MariaDB (XAMPP, WAMP…).

```bash
composer install
```

```bash
copy .env.example .env
```

Adapter `DB_USER` / `DB_PASSWORD` dans `.env`, puis créer la base
(ou importer les deux fichiers via phpMyAdmin, dans cet ordre) :

```bash
mysql -u root -p --default-character-set=utf8mb4 -e "source database/schema.sql"
```

```bash
mysql -u root -p --default-character-set=utf8mb4 -e "source database/seed.sql"
```

Lancer le serveur puis ouvrir http://localhost:8000 :

```bash
composer serve
```

> `composer serve` = `php -S localhost:8000 index.php` depuis la racine.
> Avec XAMPP/WAMP, placer le projet dans `htdocs` et renseigner `APP_BASE_PATH=/DevOps-MVC-DAO` dans `.env`.

### Comptes de test

Connexion avec l'identifiant **nom.prenom** (insensible à la casse et aux accents).

| Identifiant | Mot de passe | Rôle |
|---|---|---|
| dupont.jean | motdepasse1 | Gérant (peut modifier/supprimer tous les posts et commentaires) |
| martin.sophie | motdepasse2 | Utilisateur |
| durand.paul | motdepasse3 | Responsable Produit |

---

## Fonctionnalités

- Inscription (nom, prénom, email, projet) / connexion `nom.prenom` / déconnexion
- Mots de passe hachés (bcrypt), session régénérée à la connexion
- Accueil : barre latérale avec le nombre de posts / utilisateurs / projets et la liste des projets
  (un clic ouvre `/posts?projet=ID`, la liste des posts filtrée sur ce projet)
- Posts : chaque post est rattaché à un projet ; liste avec recherche, filtre par projet, tri ;
  création, modification, suppression (auteur ou gérant)
- Commentaires sur les posts
- Projets : liste, membres et posts de chaque projet
- Protection CSRF sur tous les formulaires, échappement XSS dans les vues

## Ajouter une fonctionnalité (exemple : les tags)

1. **Modèle** : créer `src/Model/Tag.php` (étend `Entity`).
2. **DAO** : créer `src/DAO/TagDAO.php` (étend `AbstractDAO`) + la table dans `schema.sql`.
3. **Contrôleur** : créer `src/Controller/TagController.php` (étend `Core\Controller`).
4. **Routes** : déclarer les URL dans `config/routes.php`.
5. **Vues** : ajouter les templates dans `views/tags/`.
