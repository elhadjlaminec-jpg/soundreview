<?php
function e(?string $texte): string {
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function decouperTitre(string $titre): array {
    $morceaux = explode(' - ', $titre, 2);
    if (count($morceaux) === 2) {
        return ['artiste' => trim($morceaux[0]), 'album' => trim($morceaux[1])];
    }
    return ['artiste' => '', 'album' => $titre];
}

function stylePochette(int $id): string {
    $teinte = ($id * 47) % 360;
    $teinte2 = ($teinte + 40) % 360;
    return "background: linear-gradient(135deg, hsl($teinte, 65%, 45%), hsl($teinte2, 70%, 22%));";
}

function initialesAlbum(string $album): string {
    $mots = preg_split('/\s+/', trim($album));
    $initiales = '';
    foreach (array_slice($mots, 0, 2) as $mot) {
        $initiales .= mb_strtoupper(mb_substr($mot, 0, 1));
    }
    return $initiales;
}

function lienActif(string $chemin): string {
    return str_ends_with($_SERVER['SCRIPT_NAME'] ?? '', $chemin) ? 'active' : '';
}
