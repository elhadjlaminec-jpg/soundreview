<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(ROLE_ADMIN);

$critiques = $pdo->query(
    "SELECT c.id, c.titre, c.note, c.date_creation, c.epingle, u.pseudo,
            (SELECT COUNT(*) FROM likes l WHERE l.id_critique = c.id) AS nb_likes
     FROM critique c
     JOIN user u ON u.id = c.id_user
     ORDER BY c.epingle DESC, c.date_creation DESC, c.id DESC"
)->fetchAll();

$titre = 'Gérer les critiques';
require __DIR__ . '/../includes/header.php';
?>

<a class="sr-lien-discret small d-inline-block mb-3" href="/soundreview/admin/index.php">
    <i class="bi bi-chevron-left"></i> Administration
</a>
<h1 class="h2 mb-4">Gérer les critiques</h1>

<div class="table-responsive">
    <table class="table table-sr table-hover">
        <thead>
            <tr>
                <th>Album</th>
                <th>Auteur</th>
                <th>Note</th>
                <th>Likes</th>
                <th>Date</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($critiques as $critique): ?>
                <?php $album = decouperTitre($critique['titre']); ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <span class="sr-mini-pochette" style="<?= stylePochette((int) $critique['id']) ?>"><?= e(initialesAlbum($album['album'])) ?></span>
                            <div>
                                <a href="/soundreview/critique.php?id=<?= $critique['id'] ?>" class="fw-bold"><?= e($album['album']) ?></a>
                                <?php if ($critique['epingle']): ?>
                                    <i class="bi bi-pin-angle-fill note" title="Épinglée"></i>
                                <?php endif; ?>
                                <div class="small text-muted-sr"><?= e($album['artiste']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= e($critique['pseudo']) ?></td>
                    <td class="note"><?= $critique['note'] ?>/10</td>
                    <td><?= $critique['nb_likes'] ?></td>
                    <td class="text-muted-sr"><?= date('d/m/Y', strtotime($critique['date_creation'])) ?></td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <form method="post" action="/soundreview/admin/epingler.php">
                                <?= champCsrf() ?>
                                <input type="hidden" name="id" value="<?= $critique['id'] ?>">
                                <button type="submit" class="btn sr-btn-icone <?= $critique['epingle'] ? 'actif' : '' ?>"
                                        title="<?= $critique['epingle'] ? 'Désépingler' : 'Épingler' ?>">
                                    <i class="bi <?= $critique['epingle'] ? 'bi-pin-angle-fill' : 'bi-pin-angle' ?>"></i>
                                </button>
                            </form>
                            <a class="btn sr-btn-icone" href="/soundreview/dashboard/modifier.php?id=<?= $critique['id'] ?>" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="/soundreview/dashboard/supprimer.php" onsubmit="return confirm('Supprimer cette critique ?');">
                                <?= champCsrf() ?>
                                <input type="hidden" name="id" value="<?= $critique['id'] ?>">
                                <input type="hidden" name="retour" value="admin">
                                <button type="submit" class="btn sr-btn-icone sr-btn-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
