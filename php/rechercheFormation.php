<?php
/**
 * PARTIE 5 - rechercheFormation.php
 * Recherche multicritère de formations : titre (texte libre), catégorie,
 * formateur, prix minimum / maximum, durée maximum, avec tri au choix.
 * Seuls les critères renseignés sont ajoutés au filtre MongoDB.
 */
require_once __DIR__ . '/connexion.php';

use MongoDB\BSON\Regex;

$criteres = [
    'titre'     => trim((string) ($_GET['titre'] ?? '')),
    'categorie' => trim((string) ($_GET['categorie'] ?? '')),
    'formateur' => trim((string) ($_GET['formateur'] ?? '')),
    'prix_min'  => trim((string) ($_GET['prix_min'] ?? '')),
    'prix_max'  => trim((string) ($_GET['prix_max'] ?? '')),
    'duree_max' => trim((string) ($_GET['duree_max'] ?? '')),
    'tri'       => (string) ($_GET['tri'] ?? 'titre'),
];

$tris = [
    'titre'      => ['Titre (A → Z)',        ['titre' => 1]],
    'prix_asc'   => ['Prix croissant',       ['prix' => 1]],
    'prix_desc'  => ['Prix décroissant',     ['prix' => -1]],
    'duree'      => ['Durée croissante',     ['duree' => 1]],
    'populaires' => ['Nombre d\'inscrits',   ['nb_inscrits' => -1, 'titre' => 1]],
];
if (!isset($tris[$criteres['tri']])) {
    $criteres['tri'] = 'titre';
}

// Construction du filtre
$filtre = [];
if ($criteres['titre'] !== '') {
    // Recherche partielle insensible à la casse (on échappe les caractères spéciaux)
    $filtre['titre'] = new Regex(preg_quote($criteres['titre'], '/'), 'i');
}
if ($criteres['categorie'] !== '') {
    $filtre['categorie'] = $criteres['categorie'];
}
if ($criteres['formateur'] !== '') {
    $filtre['formateur'] = new Regex(preg_quote($criteres['formateur'], '/'), 'i');
}
if (is_numeric($criteres['prix_min'])) {
    $filtre['prix']['$gte'] = (float) $criteres['prix_min'];
}
if (is_numeric($criteres['prix_max'])) {
    $filtre['prix']['$lte'] = (float) $criteres['prix_max'];
}
if (is_numeric($criteres['duree_max'])) {
    $filtre['duree'] = ['$lte' => (int) $criteres['duree_max']];
}

// Requête : filtre + nombre d'inscrits + moyenne des notes
$resultats = $formations->aggregate([
    ['$match' => (object) $filtre],
    ['$lookup' => [
        'from'         => 'inscriptions',
        'localField'   => '_id',
        'foreignField' => 'formation_id',
        'as'           => 'inscriptions',
    ]],
    ['$addFields' => [
        'nb_inscrits'  => ['$size' => '$inscriptions'],
        'moyenne_note' => ['$avg' => '$inscriptions.note'],
    ]],
    ['$project' => ['inscriptions' => 0]],
    ['$sort' => $tris[$criteres['tri']][1]],
])->toArray();

$categories = $formations->distinct('categorie');
sort($categories);

$titre = 'Recherche multicritère de formations';
require __DIR__ . '/includes/header.php';
?>

<form method="get" class="grille">
    <div>
        <label for="titre">Titre contient</label>
        <input type="text" id="titre" name="titre" value="<?= e($criteres['titre']) ?>" placeholder="ex : python">
    </div>
    <div>
        <label for="categorie">Catégorie</label>
        <select id="categorie" name="categorie">
            <option value="">-- Toutes --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat) ?>" <?= $criteres['categorie'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="formateur">Formateur</label>
        <input type="text" id="formateur" name="formateur" value="<?= e($criteres['formateur']) ?>">
    </div>
    <div>
        <label for="prix_min">Prix min (€)</label>
        <input type="number" id="prix_min" name="prix_min" min="0" value="<?= e($criteres['prix_min']) ?>">
    </div>
    <div>
        <label for="prix_max">Prix max (€)</label>
        <input type="number" id="prix_max" name="prix_max" min="0" value="<?= e($criteres['prix_max']) ?>">
    </div>
    <div>
        <label for="duree_max">Durée max (semaines)</label>
        <input type="number" id="duree_max" name="duree_max" min="0" value="<?= e($criteres['duree_max']) ?>">
    </div>
    <div>
        <label for="tri">Trier par</label>
        <select id="tri" name="tri">
            <?php foreach ($tris as $cle => [$libelle]): ?>
                <option value="<?= e($cle) ?>" <?= $criteres['tri'] === $cle ? 'selected' : '' ?>><?= e($libelle) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <button type="submit">Rechercher</button>
        <a href="rechercheFormation.php">Réinitialiser</a>
    </div>
</form>

<p><strong><?= count($resultats) ?></strong> formation(s) trouvée(s).</p>

<table>
    <thead>
    <tr>
        <th>Titre</th><th>Catégorie</th><th>Formateur</th><th>Prix (€)</th>
        <th>Durée</th><th>Inscrits</th><th>Moyenne des notes</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($resultats as $f): ?>
        <tr>
            <td><?= e($f['titre']) ?></td>
            <td><?= e($f['categorie']) ?></td>
            <td><?= e($f['formateur'] ?? '') ?></td>
            <td><?= e(number_format((float) $f['prix'], 2, ',', ' ')) ?></td>
            <td><?= e($f['duree'] ?? '') ?></td>
            <td><?= (int) $f['nb_inscrits'] ?></td>
            <td><?= $f['moyenne_note'] !== null ? e(number_format($f['moyenne_note'], 2, ',', ' ')) : '-' ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$resultats): ?>
        <tr><td colspan="7">Aucune formation ne correspond à ces critères.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . '/includes/footer.php'; ?>
