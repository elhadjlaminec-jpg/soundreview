<?php
$valeurs = [
    'artiste'    => trim($_POST['artiste'] ?? ''),
    'album'      => trim($_POST['album'] ?? ''),
    'note'       => trim($_POST['note'] ?? ''),
    'contenu'    => trim($_POST['contenu'] ?? ''),
    'categories' => array_map('intval', $_POST['categories'] ?? []),
];

$erreurs = [];

if ($valeurs['artiste'] === '' || $valeurs['album'] === '') {
    $erreurs[] = "L'artiste et l'album sont obligatoires.";
}
if (mb_strlen($valeurs['artiste'] . ' - ' . $valeurs['album']) > 150) {
    $erreurs[] = "L'artiste et l'album sont trop longs.";
}
if (!ctype_digit($valeurs['note']) || (int) $valeurs['note'] > 10) {
    $erreurs[] = 'La note doit être un nombre entier entre 0 et 10.';
}
if (mb_strlen($valeurs['contenu']) < 20) {
    $erreurs[] = 'La critique doit faire au moins 20 caractères.';
}

$idsValides = array_column($categories, 'id');
$valeurs['categories'] = array_values(array_intersect($valeurs['categories'], $idsValides));
if (empty($valeurs['categories'])) {
    $erreurs[] = 'Choisis au moins un genre.';
}
