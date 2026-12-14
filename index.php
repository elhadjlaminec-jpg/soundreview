<?php
require_once __DIR__ . '/config/database.php';

$categorieChoisie = (int) ($_GET['categorie'] ?? 0);
$noteMin          = (int) ($_GET['note_min'] ?? 0);

$categories = $pdo->query('SELECT id, nom FROM categorie ORDER BY nom')->fetchAll();

$sql = "SELECT c.id, c.titre, c.contenu, c.note, c.date_creation, c.epingle, u.pseudo,
               COUNT(DISTINCT l.id_user) AS nb_likes,
               GROUP_CONCAT(DISTINCT cat.nom ORDER BY cat.nom SEPARATOR ', ') AS categories,
               GROUP_CONCAT(DISTINCT cat.id) AS ids_categories
        FROM critique c
        JOIN user u                     ON u.id = c.id_user
        LEFT JOIN likes l               ON l.id_critique = c.id
        LEFT JOIN critique_categorie cc ON cc.id_critique = c.id
        LEFT JOIN categorie cat         ON cat.id = cc.id_categorie
        WHERE c.note >= :note_min";
$parametres = ['note_min' => $noteMin];

if ($categorieChoisie > 0) {
    $sql .= " AND c.id IN (SELECT id_critique FROM critique_categorie WHERE id_categorie = :categorie)";
    $parametres['categorie'] = $categorieChoisie;
}

$sql .= " GROUP BY c.id, c.titre, c.contenu, c.note, c.date_creation, c.epingle, u.pseudo
         ORDER BY c.epingle DESC, c.date_creation DESC, c.id DESC";

$requete = $pdo->prepare($sql);
$requete->execute($parametres);
$critiques = $requete->fetchAll();

$titre = 'Accueil';
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Les dernières critiques</h1>
        <p class="text-muted-sr mb-0">Des avis sur les albums qui comptent, notés sur 10.</p>
    </div>

    <form method="get" id="filtres" class="d-flex flex-wrap gap-2">
        <select name="categorie" id="filtre-categorie" class="form-select form-select-sm w-auto">
            <option value="0">Tous les genres</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= $categorie['id'] ?>" <?= $categorie['id'] == $categorieChoisie ? 'selected' : '' ?>>
                    <?= e($categorie['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="note_min" id="filtre-note" class="form-select form-select-sm w-auto">
            <option value="0">Toutes les notes</option>
            <?php foreach ([5, 7, 8, 9, 10] as $note): ?>
                <option value="<?= $note ?>" <?= $note === $noteMin ? 'selected' : '' ?>>
                    <?= $note === 10 ? '10/10 uniquement' : $note . '/10 et plus' ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-sr btn-sm">Filtrer</button>
    </form>
</div>

<?php if (empty($critiques)): ?>
    <p class="text-muted-sr">Aucune critique ne correspond à ces filtres.</p>
<?php endif; ?>

<div class="row g-4" id="liste-critiques">
    <?php foreach ($critiques as $critique): ?>
        <div class="col-sm-6 col-lg-4 carte-critique"
             data-note="<?= $critique['note'] ?>"
             data-categories="<?= e($critique['ids_categories']) ?>">
            <article class="card h-100 <?= $critique['epingle'] ? 'card-epinglee' : '' ?>">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <?php if ($critique['epingle']): ?>
                            <span class="badge text-bg-warning">Épinglée</span>
                        <?php else: ?>
                            <span></span>
                        <?php endif; ?>
                        <span class="note fs-5"><?= $critique['note'] ?>/10</span>
                    </div>

                    <h2 class="h5 card-title">
                        <a href="/soundreview/critique.php?id=<?= $critique['id'] ?>" class="stretched-link text-reset text-decoration-none">
                            <?= e($critique['titre']) ?>
                        </a>
                    </h2>

                    <p class="small text-muted-sr mb-2">
                        par <?= e($critique['pseudo']) ?> · <?= date('d/m/Y', strtotime($critique['date_creation'])) ?>
                    </p>

                    <p class="card-text flex-grow-1">
                        <?= e(mb_strimwidth($critique['contenu'], 0, 140, '…')) ?>
                    </p>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <?php if ($critique['categories']): ?>
                                <?php foreach (explode(', ', $critique['categories']) as $nomCategorie): ?>
                                    <span class="badge badge-categorie"><?= e($nomCategorie) ?></span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <span class="small text-muted-sr text-nowrap">♥ <?= $critique['nb_likes'] ?></span>
                    </div>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
