<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(ROLE_CRITIQUE);

$id = (int) ($_GET['id'] ?? 0);

$requete = $pdo->prepare('SELECT id, titre, contenu, note, id_user FROM critique WHERE id = ?');
$requete->execute([$id]);
$critique = $requete->fetch();

if (!$critique || ($critique['id_user'] != $_SESSION['user']['id'] && roleActuel() < ROLE_ADMIN)) {
    ajouterMessage("Cette critique n'existe pas ou ne t'appartient pas.", 'danger');
    header('Location: /soundreview/dashboard/index.php');
    exit;
}

$categories = $pdo->query('SELECT id, nom FROM categorie ORDER BY nom')->fetchAll();

$requete = $pdo->prepare('SELECT id_categorie FROM critique_categorie WHERE id_critique = ?');
$requete->execute([$id]);

$album = decouperTitre($critique['titre']);
$valeurs = [
    'artiste'    => $album['artiste'],
    'album'      => $album['album'],
    'note'       => $critique['note'],
    'contenu'    => $critique['contenu'],
    'categories' => $requete->fetchAll(PDO::FETCH_COLUMN),
];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf($_SERVER['REQUEST_URI']);
    require __DIR__ . '/../includes/valider-critique.php';

    if (empty($erreurs)) {
        $requete = $pdo->prepare('UPDATE critique SET titre = ?, contenu = ?, note = ? WHERE id = ?');
        $requete->execute([
            $valeurs['artiste'] . ' - ' . $valeurs['album'],
            $valeurs['contenu'],
            (int) $valeurs['note'],
            $id,
        ]);

        $pdo->prepare('DELETE FROM critique_categorie WHERE id_critique = ?')->execute([$id]);
        $requete = $pdo->prepare('INSERT INTO critique_categorie (id_critique, id_categorie) VALUES (?, ?)');
        foreach ($valeurs['categories'] as $idCategorie) {
            $requete->execute([$id, $idCategorie]);
        }

        ajouterMessage('Critique modifiée.');
        header('Location: /soundreview/critique.php?id=' . $id);
        exit;
    }
}

$titre = 'Modifier la critique';
$texteBouton = 'Enregistrer';
require __DIR__ . '/../includes/header.php';
?>

<div class="sr-largeur-form">
    <h1 class="h2 mb-4">Modifier la critique</h1>
    <?php require __DIR__ . '/../includes/formulaire-critique.php'; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
