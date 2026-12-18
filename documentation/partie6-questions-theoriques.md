# Partie 6 : Questions théoriques

## 1. Différences entre SQL et NoSQL

| Critère | SQL (MySQL, PostgreSQL…) | NoSQL orienté documents (MongoDB) |
|---|---|---|
| Modèle de données | Tables, lignes et colonnes | Collections de documents JSON/BSON |
| Schéma | Fixe, défini à l'avance (`CREATE TABLE`) | Flexible : deux documents d'une même collection peuvent avoir des champs différents (un validateur `$jsonSchema` reste possible, comme dans notre partie 1) |
| Relations | Clés étrangères et jointures (`JOIN`) | Documents imbriqués ou références, jointure ponctuelle avec `$lookup` |
| Langage | SQL, standardisé | API / langage de requête propre (`find`, `aggregate`…) |
| Transactions | ACID natives, multi-tables | Atomicité garantie au niveau d'un document ; transactions multi-documents possibles depuis la version 4.0, mais plus coûteuses |
| Montée en charge | Surtout verticale (serveur plus puissant) | Horizontale (sharding sur plusieurs serveurs) et réplication (replica sets) |
| Cohérence | Forte | Configurable (read/write concern), souvent privilégie la disponibilité |

En résumé, une base SQL privilégie l'intégrité et la structure, alors que MongoDB privilégie la souplesse du schéma, la performance en lecture et la scalabilité horizontale.

## 2. Documents imbriqués et références

**Documents imbriqués (embedding)** : on stocke les données liées directement dans le document parent.

```json
{
  "nom": "RADJI",
  "prenom": "Halil",
  "inscriptions": [
    { "formation": "Développement Web", "statut": "en cours", "note": 15 }
  ]
}
```

- Avantages : une seule lecture pour tout récupérer, pas de jointure, mise à jour atomique du document.
- Inconvénients : duplication des données, taille d'un document limitée à 16 Mo, difficile si le tableau grossit sans limite.
- À utiliser pour les relations « 1 à quelques-uns », les données toujours lues ensemble (ex : l'adresse d'un étudiant, les chapitres d'une formation).

**Références (referencing)** : on stocke l'`_id` d'un autre document, comme une clé étrangère.

```json
{ "etudiant_id": ObjectId("..."), "formation_id": ObjectId("..."), "statut": "en cours", "note": 15 }
```

- Avantages : pas de duplication, données mises à jour à un seul endroit, adapté aux relations « plusieurs à plusieurs » et aux volumes importants.
- Inconvénients : il faut plusieurs requêtes ou un `$lookup` pour reconstituer l'information.

**Notre choix** : `etudiants` et `formations` sont des entités indépendantes et la relation entre elles est de type N:N avec ses propres attributs (date, statut, note). Nous avons donc utilisé une collection `inscriptions` avec des références (`etudiant_id`, `formation_id`), et `$lookup` dans les agrégations et les pages PHP.

## 3. Avantages de MongoDB

- **Schéma flexible** : on peut ajouter un champ (ex : `linkedin` pour un étudiant) sans migration de la base.
- **Format proche du code** : les documents JSON/BSON correspondent directement aux tableaux PHP et aux objets JavaScript.
- **Performances en lecture** grâce aux documents imbriqués (moins de jointures) et aux index (simples, composés, texte, géospatiaux).
- **Scalabilité horizontale** avec le sharding, et **haute disponibilité** avec les replica sets (bascule automatique).
- **Framework d'agrégation** puissant (`$match`, `$group`, `$lookup`, `$sort`…) pour les statistiques, comme dans la partie 4.
- Adapté aux **gros volumes** et aux données semi-structurées (logs, contenus, catalogues, IoT).
- Large écosystème : pilotes officiels (PHP, Node, Python…), MongoDB Compass, Atlas (cloud).

## 4. Cas où MySQL serait préférable

- **Transactions complexes et intégrité forte** : banque, paiement, comptabilité, gestion de stock, où plusieurs tables doivent être modifiées de façon ACID.
- **Données très relationnelles** avec beaucoup de jointures entre de nombreuses entités (ERP, gestion de scolarité complète).
- **Schéma stable et bien connu** où l'on veut que la base impose les contraintes (clés étrangères, `UNIQUE`, `CHECK`, cascades).
- **Reporting et requêtes ad hoc** en SQL standard, compatibles avec de nombreux outils de BI.
- **Équipe et hébergement** : compétences SQL répandues, MySQL disponible sur presque tous les hébergements mutualisés.

Pour notre plateforme e-learning, la partie paiement des formations serait par exemple un bon candidat pour MySQL, tandis que le catalogue de formations et le suivi des apprenants conviennent bien à MongoDB.
