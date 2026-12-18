<?php
/**
 * PARTIE 5 - connexion.php
 * Connexion à la base MongoDB "elearning" avec la bibliothèque mongodb/mongodb.
 * Ce fichier est inclus par toutes les autres pages.
 */

require_once __DIR__ . '/../vendor/autoload.php';

use MongoDB\Client;

function getDatabase(): MongoDB\Database
{
    static $db = null;

    if ($db === null) {
        $config = require __DIR__ . '/config/database.php';
        try {
            $client = new Client($config['uri']);
            $db = $client->selectDatabase($config['db']);
            // Vérifie que le serveur répond
            $db->command(['ping' => 1]);
        } catch (Throwable $e) {
            http_response_code(500);
            die('<p style="color:red">Erreur de connexion à MongoDB : '
                . htmlspecialchars($e->getMessage()) . '</p>');
        }
    }

    return $db;
}

/** Échappe une valeur pour l'affichage HTML. */
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Raccourcis vers les collections
$db           = getDatabase();
$etudiants    = $db->etudiants;
$formations   = $db->formations;
$inscriptions = $db->inscriptions;
