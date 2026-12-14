<?php
// Fonctions utilitaires partagées. Responsable : Membre 1

// Échapper tout texte affiché (protection XSS)
function e(?string $texte): string {
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}
