<?php
/**
 * PARTIE 5 - ajoutEtudiant.php
 * Formulaire d'ajout d'un étudiant (insertOne), avec inscription facultative
 * à une formation (insertion dans la collection "inscriptions").
 */
require_once __DIR__ . '/connexion.php';

use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

$niveaux = ['Licence 1', 'Licence 2', 'Licence 3', 'Master 1', 'Master 2'];
$erreurs = [];
$valeurs = ['nom' => '', 'prenom' => '', 'email' => '', 'age' => '', 'niveau' => '', 'formation_id' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valeurs as $champ => $_) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }

    // Validation des champs
    if ($valeurs['nom'] === '')    { $erreurs[] = 'Le nom est obligatoire.'; }
    if ($valeurs['prenom'] === '') { $erreurs[] = 'Le prénom est obligatoire.'; }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email n'est pas valide.";
    } elseif ($etudiants->countDocuments(['email' => $valeurs['email']]) > 0) {
        $erreurs[] = 'Un étudiant avec cet email existe déjà.';
    }
    $age = filter_var($valeurs['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 15, 'max_range' => 99]]);
    if ($age === false) { $erreurs[] = "L'âge doit être un entier entre 15 et 99."; }
    if (!in_array($valeurs['niveau'], $niveaux, true)) { $erreurs[] = 'Le niveau est invalide.'; }

    $formationId = null;
    if ($valeurs['formation_id'] !== '') {
        try {
            $formationId = new ObjectId($valeurs['formation_id']);
            if ($formations->countDocuments(['_id' => $formationId]) === 0) {
                $erreurs[] = 'Formation introuvable.';
            }
        } catch (Throwable $ex) {
            $erreurs[] = 'Formation invalide.';
        }
    }

    if (!$erreurs) {
        // Insertion de l'étudiant (age en entier pour respecter le validateur $jsonSchema)
        $resultat = $etudiants->insertOne([
            'nom'    => mb_strtoupper($valeurs['nom']),
            'prenom' => $valeurs['prenom'],
            'email'  => $valeurs['email'],
            'age'    => (int) $age,
            'niveau' => $valeurs['niveau'],
        ]);

        // Inscription facultative à une formation
        if ($formationId !== null) {
            $inscriptions->insertOne([
                'etudiant_id'      => $resultat->getInsertedId(),
                'formation_id'     => $formationId,
                'date_inscription' => new UTCDateTime(),
                'statut'           => 'en cours',
            ]);
        }

        header('Location: listeEtudiants.php?ajout=ok');
        exit;
    }
}

$listeFormations = $formations->find([], ['sort' => ['titre' => 1], 'projection' => ['titre' => 1]]);

$titre = 'Ajouter un étudiant';
require __DIR__ . '/includes/header.php';
?>

<?php if ($erreurs): ?>
    <div class="erreur">
        <ul><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" class="grille">
    <div>
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom" required value="<?= e($valeurs['nom']) ?>">
    </div>
    <div>
        <label for="prenom">Prénom *</label>
        <input type="text" id="prenom" name="prenom" required value="<?= e($valeurs['prenom']) ?>">
    </div>
    <div>
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required value="<?= e($valeurs['email']) ?>">
    </div>
    <div>
        <label for="age">Âge *</label>
        <input type="number" id="age" name="age" min="15" max="99" required value="<?= e($valeurs['age']) ?>">
    </div>
    <div>
        <label for="niveau">Niveau *</label>
        <select id="niveau" name="niveau" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($niveaux as $n): ?>
                <option value="<?= e($n) ?>" <?= $valeurs['niveau'] === $n ? 'selected' : '' ?>><?= e($n) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="formation_id">Inscrire à une formation (facultatif)</label>
        <select id="formation_id" name="formation_id">
            <option value="">-- Aucune --</option>
            <?php foreach ($listeFormations as $f): ?>
                <option value="<?= e($f['_id']) ?>" <?= $valeurs['formation_id'] === (string) $f['_id'] ? 'selected' : '' ?>>
                    <?= e($f['titre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div><button type="submit">Ajouter</button></div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
