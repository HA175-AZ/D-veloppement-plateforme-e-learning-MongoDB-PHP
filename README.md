# Développement d'une plateforme e-learning avec MongoDB et PHP

TP Master 1 : base de données `elearning` (collections `etudiants`, `formations`, `inscriptions`) et application PHP.

## Arborescence

```
database/
  01-modelisation.js       Partie 1 : création des collections et validateurs
  02-insertions.js         Partie 2 : 10 étudiants, 8 formations, 15 inscriptions
  03-crud.js               Partie 3 : requêtes CRUD
  04-aggregations.js       Partie 4 : agrégations
php/
  config/database.php      Paramètres de connexion (URI et nom de la base)
  connexion.php            Partie 5 : connexion à MongoDB
  index.php                Page d'accueil
  listeEtudiants.php       Partie 5 : affichage HTML des étudiants
  ajoutEtudiant.php        Partie 5 : formulaire d'ajout d'un étudiant
  rechercheFormation.php   Partie 5 : recherche multicritère de formations
  statistiques.php         Partie 5 : statistiques (agrégations)
  includes/                En-tête et pied de page HTML communs
  assets/style.css         Feuille de style
documentation/
  modelisation.md
  partie6-questions-theoriques.md   Partie 6 : questions théoriques
```

## Prérequis

- PHP 8.1 ou plus avec l'extension `mongodb` (`pecl install mongodb`, ou `apt install php-mongodb`)
- Composer
- MongoDB (local sur `mongodb://localhost:27017`) et `mongosh`

## Installation et lancement

```bash
# 1. Dépendances PHP (bibliothèque mongodb/mongodb)
composer install

# 2. Création et remplissage de la base
mongosh database/01-modelisation.js
mongosh database/02-insertions.js

# 3. Lancement du serveur PHP
php -S localhost:8000 -t php
```

Ouvrir ensuite http://localhost:8000.

Pour une autre adresse de serveur ou une autre base, définir les variables d'environnement `MONGODB_URI` et `MONGODB_DB` (ou modifier `php/config/database.php`).

## Partie 5 : fonctionnalités

- **Affichage HTML** : `listeEtudiants.php` liste les étudiants avec leurs formations (jointure `$lookup`).
- **Ajout d'étudiants** : `ajoutEtudiant.php` valide le formulaire (champs obligatoires, email valide et unique, âge entier, niveau) puis fait un `insertOne`, avec inscription facultative à une formation.
- **Recherche multicritère** : `rechercheFormation.php` combine titre, catégorie, formateur, prix min/max et durée max, avec plusieurs tris.
- **Statistiques** : `statistiques.php` affiche les totaux, le prix moyen, la formation la plus chère, les inscriptions et moyennes par formation, les répartitions par catégorie, niveau et statut.

## Partie 6

Voir [documentation/partie6-questions-theoriques.md](documentation/partie6-questions-theoriques.md).
