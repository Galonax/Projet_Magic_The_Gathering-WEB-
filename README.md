# Magic The Gathering — Gestionnaire de collection

Application web PHP pour gérer une collection de cartes *Magic The Gathering* : afficher, ajouter, modifier et supprimer des cartes, les rattacher à une extension, et consulter un journal des actions.

Projet réalisé dans un cadre scolaire, avec une architecture **MVC** sans framework, un moteur de templates **Twig** et une base de données **MySQL**.

---

## Sommaire

- [Fonctionnalités](#fonctionnalités)
- [Technologies](#technologies)
- [Installation](#installation)
- [Utilisation](#utilisation)
- [Architecture](#architecture)
- [Base de données](#base-de-données)
- [Routes](#routes)
- [Journal des actions](#journal-des-actions)
- [Tests](#tests)
- [État d'avancement](#état-davancement)

---

## Fonctionnalités

- **Liste des cartes** dans un tableau (image, nom, coût, type, rareté, force/endurance, extension avec son icône, illustrateur).
- **Ajout** d'une carte via un formulaire validé.
- **Modification** d'une carte : formulaire prérempli, extension présélectionnée.
- **Suppression** d'une carte.
- **Extensions** : création d'une extension (nom complet + code d'icône [Keyrune](https://keyrune.andrewgioia.com/icons.html)) et liaison à chaque carte.
- **Messages** de retour colorés selon le résultat (vert : succès, bleu : information, rouge : erreur), gérés par une classe `Message`.
- **Journal des actions** : chaque création, modification ou suppression (réussie ou non) est enregistrée dans un fichier daté par mois, consultable depuis le site.
- **Page d'erreur** affichée si une exception n'est pas gérée.

---

## Technologies

| Domaine | Outil |
|---|---|
| Langage | PHP 8.4 |
| Dépendances | Composer |
| Templates | Twig 3 |
| Base de données | MySQL (InnoDB, `utf8mb4`) via PDO |
| Tests | PHPUnit |
| Interface | Materialize 1.0.0, Material Icons, Keyrune |
| Environnement de développement | WAMP (Windows) |

---

## Installation

### 1. Prérequis

- PHP 8.x et un serveur web (WAMP, XAMPP, ou équivalent)
- MySQL
- [Composer](https://getcomposer.org/download/)
- Git

### 2. Récupérer le projet

```bash
git clone <URL_DU_DEPOT>
cd <NOM_DU_DOSSIER>
composer install
```

Le dossier du projet doit se trouver dans le répertoire servi par ton serveur web (par exemple `C:\wamp64\www\`).

### 3. Créer les bases de données

Crée deux bases en `utf8mb4` : une pour l'application et une pour les tests, puis importe le schéma dans chacune :

```sql
CREATE DATABASE mtg CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE DATABASE mtg_test CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

Importe ensuite le fichier `dump-sql/mtg.sql` dans `mtg` et dans `mtg_test`.

### 4. Configurer la connexion

Les identifiants de connexion ne sont **pas versionnés** (les fichiers `.ini` sont dans le `.gitignore`). Crée-les à la main dans le dossier `config/` :

**`config/dev.ini`**

```ini
;config dev
[DB]
dsn = 'mysql:host=localhost;dbname=mtg;charset=utf8';
user = 'TON_UTILISATEUR';
pass = 'TON_MOT_DE_PASSE';
```

**`config/tests.ini`** (même contenu, avec la base de test)

```ini
;config tests
[DB]
dsn = 'mysql:host=localhost;dbname=mtg_test;charset=utf8';
user = 'TON_UTILISATEUR';
pass = 'TON_MOT_DE_PASSE';
```

### 5. Lancer l'application

Démarre ton serveur web et ouvre dans le navigateur :

```text
http://localhost/<NOM_DU_DOSSIER>/
```

---

## Utilisation

1. **Créer une extension** (menu « Ajouter une extension ») : nom complet et code Keyrune (ex : `lea`). Une carte ne peut être créée qu'avec une extension existante.
2. **Ajouter une carte** (menu « Ajouter une carte ») : remplis le formulaire, choisis la rareté et l'extension.
3. **Modifier / supprimer** une carte avec les icônes de la colonne « Options » de l'accueil.
4. **Consulter le journal** (menu « Logs ») : choisis un mois dans la colonne de gauche.

---

## Architecture

Le projet suit le motif **MVC**, complété par une couche **Service** et des **DAO** pour l'accès aux données.

```text
.
├─ config/                  Configuration (Config.php, ConfigMode.php, *.ini non versionnés)
├─ controllers/
│  ├─ MainController.php    Accueil, logs, connexion
│  ├─ CardController.php    Cartes et extensions
│  └─ Router/
│     ├─ Router.php         Choisit la route selon ?action=
│     ├─ Route.php          Classe abstraite (get / post / getParam)
│     └─ Route/             Une classe par action (RouteIndex, RouteAddCard, ...)
├─ exceptions/              Réservé aux exceptions personnalisées
├─ helpers/                 UUID.php, Message.php
├─ logs/                    Fichiers de journal (MTG_MM_AAAA.log, non versionnés)
├─ models/                  Card, Extension, CardDAO, ExtensionDAO, BasePDODAO
├─ public/css/              main.css
├─ services/                CardService, ExtensionService, LogService
├─ tests/                   Tests PHPUnit
├─ views/                   Gabarits Twig
├─ dump-sql/                Script SQL de création des tables
├─ composer.json
└─ index.php                Point d'entrée unique
```

### Flux d'une requête

```text
index.php  →  Router  →  Route  →  Controller  →  Service  →  DAO  →  MySQL
                                       │
                                       └→  vue Twig (rendu HTML)
```

- Le **Router** lit le paramètre `action` de l'URL et transmet à la bonne **Route**.
- La **Route** vérifie les paramètres reçus (`$_GET` / `$_POST`) puis appelle le **contrôleur**.
- Le **contrôleur** coordonne les services, prépare un `Message` et rend la vue.
- Le **service** transforme les données brutes des DAO en objets (`Card`, `Extension`).
- Le **DAO** exécute les requêtes SQL préparées (PDO) et renvoie des tableaux bruts.

---

## Base de données

Deux tables liées par une clé étrangère.

**`extensions`**

| Colonne | Type | Remarque |
|---|---|---|
| `id` | INT | Clé primaire, auto-incrémentée |
| `name` | VARCHAR(255) | Nom complet, obligatoire |
| `code` | VARCHAR(50) | Code d'icône Keyrune, obligatoire |

**`card`**

| Colonne | Type | Remarque |
|---|---|---|
| `id` | CHAR(36) | Clé primaire |
| `name` | VARCHAR(255) | Obligatoire |
| `cost` | VARCHAR(50) | Ex : `{1}{R}{R}` |
| `types` | VARCHAR(255) | Ex : `Créature — Elfe` |
| `flavortext` | TEXT | Facultatif |
| `textbox` | TEXT | Facultatif |
| `rarity` | VARCHAR(50) | Commune, Peu commune, Rare, Rare-Mythique |
| `power` | INT | Facultatif |
| `toughness` | INT | Facultatif |
| `extension` | INT | Clé étrangère vers `extensions.id` |
| `illustrator` | VARCHAR(255) | Obligatoire |
| `urlImg` | VARCHAR(500) | Obligatoire |

---

## Routes

Toutes les pages passent par `index.php?action=...`.

| Action | Description | Contrôleur |
|---|---|---|
| *(aucune)* | Accueil : liste des cartes | `MainController` |
| `add-card` | Formulaire d'ajout (GET) / création (POST) | `CardController` |
| `edit-card&id=...` | Formulaire prérempli (GET) / modification (POST) | `CardController` |
| `del-card&id=...` | Suppression d'une carte | `CardController` |
| `add-card-extension` | Formulaire d'ajout (GET) / création d'une extension (POST) | `CardController` |
| `logs` (`&month=&year=`) | Journal des actions | `MainController` |
| `login` | Page de connexion (maquette) | `MainController` |

Une action inconnue redirige vers l'accueil.

---

## Journal des actions

Chaque action qui modifie la base est enregistrée dans `logs/MTG_MM_AAAA.log` (un fichier par mois). Format d'une ligne :

```text
2026-12-18 09:58:44 | SUCCESS | UPDATE | Carte Teddy (6b24febcc08d7)
```

Les champs sont : date, statut (`SUCCESS` ou `ERROR`), action (`CREATE`, `UPDATE`, `DELETE`) et détails. La page « Logs » liste les mois disponibles et affiche les lignes du mois choisi, les plus récentes en premier.

---

## Tests

Les tests utilisent la base `mtg_test` (configurée dans `config/tests.ini`), isolée de la base de l'application. Depuis le dossier `tests/` :

```bash
../vendor/bin/phpunit --bootstrap ../vendor/autoload.php CardTest.php
```

Ou depuis la racine du projet pour tout lancer :

```bash
./vendor/bin/phpunit tests
```

Tests présents :

- `CardTest` : récupération de toutes les cartes, d'une carte par identifiant, et cas d'un identifiant inexistant.
- `UUIDTest` : génération des identifiants UUID.


---

## Auteur

*BORG Alexandre : Projet WEB Magic the gathering, 2026
