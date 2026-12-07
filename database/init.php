<?php
// Crée la base SQLite à partir de schema.sql (sans avoir besoin de la commande sqlite3)
// Usage : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/ecole.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
echo "Base créée : database/ecole.sqlite\n";
