<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!estConnecte()) {
    http_response_code(401);
    echo json_encode(['erreur' => 'Connecte-toi pour liker.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erreur' => 'Méthode non autorisée.']);
    exit;
}

if (!csrfValide()) {
    http_response_code(403);
    echo json_encode(['erreur' => 'Session expirée, recharge la page.']);
    exit;
}

$idCritique = (int) ($_POST['id'] ?? 0);
$idUser = $_SESSION['user']['id'];

$requete = $pdo->prepare('SELECT COUNT(*) FROM critique WHERE id = ?');
$requete->execute([$idCritique]);
if ($requete->fetchColumn() == 0) {
    http_response_code(404);
    echo json_encode(['erreur' => 'Critique introuvable.']);
    exit;
}

$requete = $pdo->prepare('SELECT COUNT(*) FROM likes WHERE id_user = ? AND id_critique = ?');
$requete->execute([$idUser, $idCritique]);
$dejaLike = $requete->fetchColumn() > 0;

if ($dejaLike) {
    $pdo->prepare('DELETE FROM likes WHERE id_user = ? AND id_critique = ?')->execute([$idUser, $idCritique]);
} else {
    $pdo->prepare('INSERT INTO likes (id_user, id_critique) VALUES (?, ?)')->execute([$idUser, $idCritique]);
}

$requete = $pdo->prepare('SELECT COUNT(*) FROM likes WHERE id_critique = ?');
$requete->execute([$idCritique]);

echo json_encode([
    'like'     => !$dejaLike,
    'nb_likes' => (int) $requete->fetchColumn(),
]);
