<?php

$dbname = 'soundreview';

$serveurs = [
    ['host' => '127.0.0.1', 'port' => 8889, 'user' => 'root', 'pass' => 'root'],
    ['host' => 'localhost', 'port' => 3306, 'user' => 'root', 'pass' => ''],
];

$pdo = null;
$derniereErreur = '';

foreach ($serveurs as $serveur) {
    try {
        $pdo = new PDO(
            "mysql:host={$serveur['host']};port={$serveur['port']};dbname=$dbname;charset=utf8mb4",
            $serveur['user'],
            $serveur['pass'],
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT            => 2,
            ]
        );
        break;
    } catch (PDOException $e) {
        $derniereErreur = $e->getMessage();
    }
}

if ($pdo === null) {
    die('Erreur de connexion à la base : ' . $derniereErreur);
}
