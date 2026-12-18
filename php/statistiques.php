<?php
/**
 * PARTIE 5 - statistiques.php
 * Affichage des statistiques calculées avec le framework d'agrégation
 * (reprend les requêtes de la partie 4).
 */
require_once __DIR__ . '/connexion.php';

// Compteurs globaux
$nbEtudiants    = $etudiants->countDocuments();
$nbFormations   = $formations->countDocuments();
$nbInscriptions = $inscriptions->countDocuments();

// Prix moyen des formations
$prixMoyen = $formations->aggregate([
    ['$group' => ['_id' => null, 'moyenne' => ['$avg' => '$prix']]],
])->toArray()[0]['moyenne'] ?? 0;

// Formation la plus chère
$plusChere = $formations->findOne([], ['sort' => ['prix' => -1]]);

// Moyenne générale des notes
$moyenneGenerale = $inscriptions->aggregate([
    ['$group' => ['_id' => null, 'moyenne' => ['$avg' => '$note']]],
])->toArray()[0]['moyenne'] ?? null;

// Nombre d'inscriptions et moyenne des notes par formation, trié par nombre d'inscriptions
$parFormation = $formations->aggregate([
    ['$lookup' => [
        'from'         => 'inscriptions',
        'localField'   => '_id',
        'foreignField' => 'formation_id',
        'as'           => 'inscriptions',
    ]],
    ['$project' => [
        'titre'           => 1,
        'categorie'       => 1,
        'prix'            => 1,
        'nb_inscriptions' => ['$size' => '$inscriptions'],
        'moyenne_notes'   => ['$avg' => '$inscriptions.note'],
    ]],
    ['$sort' => ['nb_inscriptions' => -1, 'titre' => 1]],
])->toArray();

// Statistiques par catégorie
$parCategorie = $formations->aggregate([
    ['$group' => [
        '_id'          => '$categorie',
        'nb_formations' => ['$sum' => 1],
        'prix_moyen'   => ['$avg' => '$prix'],
    ]],
    ['$sort' => ['nb_formations' => -1, '_id' => 1]],
])->toArray();

// Répartition des étudiants par niveau
$parNiveau = $etudiants->aggregate([
    ['$group' => ['_id' => '$niveau', 'total' => ['$sum' => 1], 'age_moyen' => ['$avg' => '$age']]],
    ['$sort' => ['_id' => 1]],
])->toArray();

// Répartition des inscriptions par statut
$parStatut = $inscriptions->aggregate([
    ['$group' => ['_id' => '$statut', 'total' => ['$sum' => 1]]],
    ['$sort' => ['total' => -1]],
])->toArray();

function nombre($valeur, int $decimales = 2): string
{
    return $valeur === null ? '-' : number_format((float) $valeur, $decimales, ',', ' ');
}

$titre = 'Statistiques';
require __DIR__ . '/includes/header.php';
?>

<div class="cartes">
    <div class="carte"><strong><?= $nbEtudiants ?></strong>étudiants</div>
    <div class="carte"><strong><?= $nbFormations ?></strong>formations</div>
    <div class="carte"><strong><?= $nbInscriptions ?></strong>inscriptions</div>
    <div class="carte"><strong><?= nombre($prixMoyen) ?> €</strong>prix moyen</div>
    <div class="carte"><strong><?= nombre($moyenneGenerale) ?></strong>moyenne générale /20</div>
</div>

<?php if ($plusChere): ?>
    <p>Formation la plus chère : <strong><?= e($plusChere['titre']) ?></strong>
        (<?= nombre($plusChere['prix']) ?> €)</p>
<?php endif; ?>

<h3>Inscriptions et moyenne des notes par formation</h3>
<table>
    <thead><tr><th>#</th><th>Formation</th><th>Catégorie</th><th>Prix (€)</th><th>Inscriptions</th><th>Moyenne des notes</th></tr></thead>
    <tbody>
    <?php foreach ($parFormation as $i => $f): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($f['titre']) ?></td>
            <td><?= e($f['categorie']) ?></td>
            <td><?= nombre($f['prix']) ?></td>
            <td><?= (int) $f['nb_inscriptions'] ?></td>
            <td><?= nombre($f['moyenne_notes']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Formations par catégorie</h3>
<table>
    <thead><tr><th>Catégorie</th><th>Nombre de formations</th><th>Prix moyen (€)</th></tr></thead>
    <tbody>
    <?php foreach ($parCategorie as $c): ?>
        <tr><td><?= e($c['_id']) ?></td><td><?= (int) $c['nb_formations'] ?></td><td><?= nombre($c['prix_moyen']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Étudiants par niveau</h3>
<table>
    <thead><tr><th>Niveau</th><th>Nombre d'étudiants</th><th>Âge moyen</th></tr></thead>
    <tbody>
    <?php foreach ($parNiveau as $n): ?>
        <tr><td><?= e($n['_id'] ?? 'Non renseigné') ?></td><td><?= (int) $n['total'] ?></td><td><?= nombre($n['age_moyen'], 1) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Inscriptions par statut</h3>
<table>
    <thead><tr><th>Statut</th><th>Nombre</th></tr></thead>
    <tbody>
    <?php foreach ($parStatut as $s): ?>
        <tr><td><?= e($s['_id']) ?></td><td><?= (int) $s['total'] ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/includes/footer.php'; ?>
