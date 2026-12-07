<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

// Chargement automatique de nos classes (sans composer dump-autoload)
spl_autoload_register(function (string $classe) {
    foreach (['controllers', 'models', 'services'] as $dossier) {
        $fichier = __DIR__ . "/../app/$dossier/$classe.php";
        if (is_file($fichier)) {
            require $fichier;
            return;
        }
    }
});

Flight::set('config', require __DIR__ . '/../app/config/config.php');
Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion SQLite partagée : Flight::db()
Flight::register(
    'db',
    PDO::class,
    ['sqlite:' . Flight::get('config')['base_de_donnees']],
    function (PDO $pdo) {
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
    }
);

Session::demarrer();

// --- Authentification ---
Flight::route('GET /inscription',                [AuthController::class, 'formulaireInscription']);
Flight::route('POST /inscription',               [AuthController::class, 'inscrire']);
Flight::route('GET /verification-email/@jeton',  [AuthController::class, 'verifierEmail']);
Flight::route('GET /connexion',                  [AuthController::class, 'formulaireConnexion']);
Flight::route('POST /connexion',                 [AuthController::class, 'connecter']);
Flight::route('POST /deconnexion',               [AuthController::class, 'deconnecter']);
Flight::route('GET /mot-de-passe-oublie',        [AuthController::class, 'formulaireOubli']);
Flight::route('POST /mot-de-passe-oublie',       [AuthController::class, 'envoyerLienOubli']);
Flight::route('GET /reinitialisation/@jeton',    [AuthController::class, 'formulaireReinit']);
Flight::route('POST /reinitialisation/@jeton',   [AuthController::class, 'reinitialiser']);

// --- Accueil ---
Flight::route('GET /', [AccueilController::class, 'index']);

Flight::start();
