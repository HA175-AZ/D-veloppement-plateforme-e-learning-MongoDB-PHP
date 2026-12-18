<?php /** @var string $titre */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? 'E-learning') ?> - Plateforme e-learning</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <h1>Plateforme e-learning</h1>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="listeEtudiants.php">Étudiants</a>
        <a href="ajoutEtudiant.php">Ajouter un étudiant</a>
        <a href="rechercheFormation.php">Rechercher une formation</a>
        <a href="statistiques.php">Statistiques</a>
    </nav>
</header>
<main>
<h2><?= e($titre ?? '') ?></h2>
