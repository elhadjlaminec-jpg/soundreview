<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(ROLE_ADMIN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf('/soundreview/admin/critiques.php');
    $id = (int) ($_POST['id'] ?? 0);
    $requete = $pdo->prepare('UPDATE critique SET epingle = 1 - epingle WHERE id = ?');
    $requete->execute([$id]);

    if ($requete->rowCount() > 0) {
        ajouterMessage('Épinglage mis à jour.');
    }
}

header('Location: /soundreview/admin/critiques.php');
exit;
