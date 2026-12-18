<?php
/**
 * PARTIE 5 - listeEtudiants.php
 * Affichage HTML de tous les étudiants, avec le nombre de formations
 * auxquelles chacun est inscrit (jointure $lookup sur "inscriptions").
 */
require_once __DIR__ . '/connexion.php';

$liste = $etudiants->aggregate([
    ['$lookup' => [
        'from'         => 'inscriptions',
        'localField'   => '_id',
        'foreignField' => 'etudiant_id',
        'as'           => 'inscriptions',
    ]],
    ['$lookup' => [
        'from'         => 'formations',
        'localField'   => 'inscriptions.formation_id',
        'foreignField' => '_id',
        'as'           => 'formations',
    ]],
    ['$project' => [
        'nom' => 1, 'prenom' => 1, 'email' => 1, 'age' => 1, 'niveau' => 1,
        'nb_inscriptions' => ['$size' => '$inscriptions'],
        'formations'      => '$formations.titre',
    ]],
    ['$sort' => ['nom' => 1, 'prenom' => 1]],
])->toArray();

$titre = 'Liste des étudiants';
require __DIR__ . '/includes/header.php';
?>

<?php if (($_GET['ajout'] ?? '') === 'ok'): ?>
    <p class="succes">L'étudiant a bien été ajouté.</p>
<?php endif; ?>

<p><?= count($liste) ?> étudiant(s) enregistré(s). <a href="ajoutEtudiant.php">+ Ajouter un étudiant</a></p>

<table>
    <thead>
    <tr>
        <th>Nom</th><th>Prénom</th><th>Email</th><th>Âge</th><th>Niveau</th>
        <th>Inscriptions</th><th>Formations suivies</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($liste as $etu): ?>
        <tr>
            <td><?= e($etu['nom']) ?></td>
            <td><?= e($etu['prenom']) ?></td>
            <td><?= e($etu['email']) ?></td>
            <td><?= e($etu['age']) ?></td>
            <td><?= e($etu['niveau'] ?? '') ?></td>
            <td><?= (int) $etu['nb_inscriptions'] ?></td>
            <td><?= e(implode(', ', (array) $etu['formations']->getArrayCopy())) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$liste): ?>
        <tr><td colspan="7">Aucun étudiant.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . '/includes/footer.php'; ?>
