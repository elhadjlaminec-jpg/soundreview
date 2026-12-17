<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(ROLE_CRITIQUE);

$categories = $pdo->query('SELECT id, nom FROM categorie ORDER BY nom')->fetchAll();

$valeurs = ['artiste' => '', 'album' => '', 'note' => '', 'contenu' => '', 'categories' => []];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf('/soundreview/dashboard/creer.php');
    require __DIR__ . '/../includes/valider-critique.php';

    if (empty($erreurs)) {
        $requete = $pdo->prepare(
            'INSERT INTO critique (titre, contenu, note, date_creation, id_user) VALUES (?, ?, ?, CURDATE(), ?)'
        );
        $requete->execute([
            $valeurs['artiste'] . ' - ' . $valeurs['album'],
            $valeurs['contenu'],
            (int) $valeurs['note'],
            $_SESSION['user']['id'],
        ]);
        $idCritique = $pdo->lastInsertId();

        $requete = $pdo->prepare('INSERT INTO critique_categorie (id_critique, id_categorie) VALUES (?, ?)');
        foreach ($valeurs['categories'] as $idCategorie) {
            $requete->execute([$idCritique, $idCategorie]);
        }

        ajouterMessage('Ta critique est publiée !');
        header('Location: /soundreview/critique.php?id=' . $idCritique);
        exit;
    }
}

$titre = 'Nouvelle critique';
$texteBouton = 'Publier';
require __DIR__ . '/../includes/header.php';
?>

<div class="sr-largeur-form">
    <h1 class="h2 mb-4">Nouvelle critique</h1>
    <?php require __DIR__ . '/../includes/formulaire-critique.php'; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
