<?php
/**
 * Paramètres de connexion à MongoDB.
 * Les valeurs peuvent être surchargées par les variables d'environnement
 * MONGODB_URI et MONGODB_DB.
 */
return [
    'uri' => getenv('MONGODB_URI') ?: 'mongodb://localhost:27017',
    'db'  => getenv('MONGODB_DB') ?: 'elearning',
];
