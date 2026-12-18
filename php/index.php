<?php
require_once __DIR__ . '/connexion.php';
$titre = 'Accueil';
require __DIR__ . '/includes/header.php';
?>
<p>Bienvenue sur la plateforme e-learning (base MongoDB <code><?= e($db->getDatabaseName()) ?></code>).</p>

<div class="cartes">
    <div class="carte"><strong><?= $etudiants->countDocuments() ?></strong>étudiants</div>
    <div class="carte"><strong><?= $formations->countDocuments() ?></strong>formations</div>
    <div class="carte"><strong><?= $inscriptions->countDocuments() ?></strong>inscriptions</div>
</div>

<ul>
    <li><a href="listeEtudiants.php">Liste des étudiants</a></li>
    <li><a href="ajoutEtudiant.php">Ajouter un étudiant</a></li>
    <li><a href="rechercheFormation.php">Recherche multicritère de formations</a></li>
    <li><a href="statistiques.php">Statistiques</a></li>
</ul>
<?php require __DIR__ . '/includes/footer.php'; ?>
