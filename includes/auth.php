<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const ROLE_UTILISATEUR = 1;
const ROLE_CRITIQUE    = 2;
const ROLE_ADMIN       = 3;

function estConnecte(): bool {
    return isset($_SESSION['user']);
}

function roleActuel(): int {
    return $_SESSION['user']['role'] ?? 0;
}

function exigerRole(int $roleMinimum): void {
    if (!estConnecte() || roleActuel() < $roleMinimum) {
        header('Location: /soundreview/connexion.php');
        exit;
    }
}

if (estConnecte() && isset($pdo)) {
    $requeteSession = $pdo->prepare('SELECT pseudo, role FROM user WHERE id = ?');
    $requeteSession->execute([$_SESSION['user']['id']]);
    $utilisateurSession = $requeteSession->fetch();

    if ($utilisateurSession) {
        $_SESSION['user']['pseudo'] = $utilisateurSession['pseudo'];
        $_SESSION['user']['role'] = (int) $utilisateurSession['role'];
    } else {
        $_SESSION = [];
        session_destroy();
    }
}
