<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(ROLE_CRITIQUE);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /soundreview/dashboard/index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$retour = roleActuel() >= ROLE_ADMIN && ($_POST['retour'] ?? '') === 'admin'
    ? '/soundreview/admin/critiques.php'
    : '/soundreview/dashboard/index.php';

exigerCsrf($retour);

$requete = $pdo->prepare('SELECT id_user FROM critique WHERE id = ?');
$requete->execute([$id]);
$auteur = $requete->fetchColumn();

if ($auteur === false || ($auteur != $_SESSION['user']['id'] && roleActuel() < ROLE_ADMIN)) {
    ajouterMessage("Cette critique n'existe pas ou ne t'appartient pas.", 'danger');
} else {
    $pdo->prepare('DELETE FROM critique WHERE id = ?')->execute([$id]);
    ajouterMessage('Critique supprimée.');
}

header('Location: ' . $retour);
exit;
