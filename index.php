<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$categorieChoisie = (int) ($_GET['categorie'] ?? 0);
$noteMin          = (int) ($_GET['note_min'] ?? 0);
$recherche        = trim($_GET['q'] ?? '');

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

if ($recherche !== '') {
    $sql .= " AND (c.titre LIKE :recherche OR u.pseudo LIKE :recherche2)";
    $parametres['recherche'] = '%' . $recherche . '%';
    $parametres['recherche2'] = '%' . $recherche . '%';
}

$sql .= " GROUP BY c.id, c.titre, c.contenu, c.note, c.date_creation, c.epingle, u.pseudo
         ORDER BY c.epingle DESC, c.date_creation DESC, c.id DESC";

$requete = $pdo->prepare($sql);
$requete->execute($parametres);
$critiques = $requete->fetchAll();

$listeComplete = $categorieChoisie === 0 && $noteMin === 0 && $recherche === '';

$mesLikes = [];
if (estConnecte()) {
    $requete = $pdo->prepare('SELECT id_critique FROM likes WHERE id_user = ?');
    $requete->execute([$_SESSION['user']['id']]);
    $mesLikes = $requete->fetchAll(PDO::FETCH_COLUMN);
}

$titre = 'Accueil';
require __DIR__ . '/includes/header.php';
?>

<section class="sr-hero mb-4">
    <p class="small fw-bold text-uppercase mb-1">Critiques d'albums</p>
    <h1 class="mb-2">Les dernières critiques</h1>
    <p class="text-muted-sr mb-0">Des avis sur les albums qui comptent, notés sur 10.</p>
</section>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="sr-chips">
        <a class="sr-chip <?= $categorieChoisie === 0 ? 'active' : '' ?>" data-categorie="0" href="?note_min=<?= $noteMin ?>">Tout</a>
        <?php foreach ($categories as $categorie): ?>
            <a class="sr-chip <?= $categorie['id'] == $categorieChoisie ? 'active' : '' ?>" data-categorie="<?= $categorie['id'] ?>"
               href="?categorie=<?= $categorie['id'] ?>&amp;note_min=<?= $noteMin ?>"><?= e($categorie['nom']) ?></a>
        <?php endforeach; ?>
    </div>

    <form method="get" id="filtres" class="d-flex flex-wrap gap-2">
        <input type="search" name="q" id="filtre-recherche" class="form-control form-control-sm sr-recherche"
               placeholder="Album, artiste, critique…" value="<?= e($recherche) ?>">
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

<p id="aucun-resultat" class="text-muted-sr <?= empty($critiques) ? '' : 'd-none' ?>">Aucune critique ne correspond à ces filtres.</p>

<div class="row g-3" id="liste-critiques" data-complet="<?= $listeComplete ? '1' : '0' ?>">
    <?php foreach ($critiques as $critique): ?>
        <?php $album = decouperTitre($critique['titre']); ?>
        <div class="col-6 col-md-4 col-xl-3 col-xxl-2 carte-critique"
             data-note="<?= $critique['note'] ?>"
             data-categories="<?= e($critique['ids_categories']) ?>"
             data-recherche="<?= e(mb_strtolower($critique['titre'] . ' ' . $critique['pseudo'])) ?>">
            <article class="card sr-carte position-relative <?= $critique['epingle'] ? 'card-epinglee' : '' ?>">
                <div class="sr-pochette" style="<?= stylePochette((int) $critique['id']) ?>">
                    <span class="sr-pochette-initiales"><?= e(initialesAlbum($album['album'])) ?></span>
                    <span class="sr-pochette-artiste"><?= e($album['artiste']) ?></span>
                    <?php if ($critique['epingle']): ?>
                        <span class="sr-badge-epingle" title="Épinglée"><i class="bi bi-pin-angle-fill"></i></span>
                    <?php endif; ?>
                    <span class="sr-note-rond"><?= $critique['note'] ?></span>
                </div>

                <h2 class="sr-carte-titre">
                    <a href="/soundreview/critique.php?id=<?= $critique['id'] ?>" class="stretched-link"><?= e($album['album']) ?></a>
                </h2>
                <p class="small text-muted-sr mb-2">
                    <?= $album['artiste'] !== '' ? e($album['artiste']) . ' · ' : '' ?><span class="note"><?= $critique['note'] ?>/10</span>
                </p>
                <p class="sr-carte-extrait mb-2"><?= e(mb_strimwidth($critique['contenu'], 0, 120, '…')) ?></p>

                <div class="d-flex justify-content-between align-items-center small text-muted-sr mt-auto">
                    <span class="text-truncate">par <?= e($critique['pseudo']) ?> · <?= date('d/m/Y', strtotime($critique['date_creation'])) ?></span>
                    <?php if (estConnecte()): ?>
                        <?php $dejaLike = in_array($critique['id'], $mesLikes); ?>
                        <button type="button" class="btn-like text-nowrap ms-2 <?= $dejaLike ? 'actif' : '' ?>" data-id="<?= $critique['id'] ?>">
                            <i class="bi <?= $dejaLike ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                            <span class="nb-likes"><?= $critique['nb_likes'] ?></span>
                        </button>
                    <?php else: ?>
                        <span class="text-nowrap ms-2"><i class="bi bi-heart-fill"></i> <?= $critique['nb_likes'] ?></span>
                    <?php endif; ?>
                </div>
                <?php if ($critique['categories']): ?>
                    <div class="mt-2">
                        <?php foreach (explode(', ', $critique['categories']) as $nomCategorie): ?>
                            <span class="badge badge-categorie"><?= e($nomCategorie) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
