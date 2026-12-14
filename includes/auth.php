<?php
// Sessions et contrôle des rôles. Responsable : Membre 2
// Utilisation en haut d'une page protégée :
//   require_once __DIR__ . '/../includes/auth.php';
//   exigerRole(ROLE_CRITIQUE);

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

// Redirige vers la connexion si l'utilisateur n'a pas au moins ce rôle
function exigerRole(int $roleMinimum): void {
    if (!estConnecte() || roleActuel() < $roleMinimum) {
        header('Location: /soundreview/connexion.php');
        exit;
    }
}
