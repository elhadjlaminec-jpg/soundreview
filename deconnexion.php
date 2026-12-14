<?php
// Déconnexion : on vide et détruit la session, puis retour à l'accueil.
// Responsable : Membre 2
require_once __DIR__ . '/includes/auth.php';

$_SESSION = [];       // vide toutes les variables de session
session_destroy();    // supprime la session côté serveur

header('Location: /soundreview/index.php');
exit;
