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
