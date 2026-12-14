<?php
// Copier ce fichier en config/database.php et adapter les identifiants.
// config/database.php est dans .gitignore : chacun garde ses identifiants locaux.
// Responsable : Membre 2

$host = 'localhost';
$dbname = 'soundreview';
$user = 'root';
$pass = '';            // XAMPP : vide ; MAMP : 'root'

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Erreur de connexion à la base : ' . $e->getMessage());
}
