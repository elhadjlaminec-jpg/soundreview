<?php
function e(?string $texte): string {
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function decouperTitre($titre) {
    $morceaux = explode(' - ', $titre, 2);
    if (count($morceaux) === 2) {
        return ['artiste' => trim($morceaux[0]), 'album' => trim($morceaux[1])];
    }
    return ['artiste' => '', 'album' => $titre];
}

function stylePochette($id) {
    $teinte = ($id * 47) % 360;
    $teinte2 = ($teinte + 40) % 360;
    return "background: linear-gradient(135deg, hsl($teinte, 65%, 45%), hsl($teinte2, 70%, 22%));";
}

function initialesAlbum($album) {
    $mots = preg_split('/\s+/', trim($album));
    $initiales = '';
    foreach (array_slice($mots, 0, 2) as $mot) {
        $initiales .= mb_strtoupper(mb_substr($mot, 0, 1));
    }
    return $initiales;
}

function lienActif($chemin) {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    return substr($script, -strlen($chemin)) === $chemin ? 'active' : '';
}

function lienDossierActif($dossier) {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    return strpos($script, $dossier) !== false ? 'active' : '';
}

function ajouterMessage($texte, $type = 'success') {
    $_SESSION['message'] = ['texte' => $texte, 'type' => $type];
}

function nomRole($role) {
    $noms = [1 => 'Utilisateur', 2 => 'Critique', 3 => 'Administrateur'];
    return $noms[$role] ?? 'Inconnu';
}
