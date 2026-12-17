<?php if ($erreurs): ?>
    <div class="alert alert-danger">
        <?php foreach ($erreurs as $erreur): ?>
            <div><?= e($erreur) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" class="sr-formulaire">
    <?= champCsrf() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="artiste" class="form-label">Artiste</label>
            <input type="text" id="artiste" name="artiste" class="form-control" maxlength="70"
                   value="<?= e($valeurs['artiste']) ?>" placeholder="Daft Punk" required>
        </div>
        <div class="col-md-6">
            <label for="album" class="form-label">Album</label>
            <input type="text" id="album" name="album" class="form-control" maxlength="70"
                   value="<?= e($valeurs['album']) ?>" placeholder="Random Access Memories" required>
        </div>

        <div class="col-md-4">
            <label for="note" class="form-label">Note sur 10</label>
            <input type="number" id="note" name="note" class="form-control" min="0" max="10"
                   value="<?= e((string) $valeurs['note']) ?>" required>
        </div>

        <div class="col-12">
            <span class="form-label d-block">Genres</span>
            <div class="sr-chips">
                <?php foreach ($categories as $categorie): ?>
                    <input type="checkbox" class="btn-check" name="categories[]" autocomplete="off"
                           id="cat-<?= $categorie['id'] ?>" value="<?= $categorie['id'] ?>"
                           <?= in_array($categorie['id'], $valeurs['categories']) ? 'checked' : '' ?>>
                    <label class="sr-chip sr-chip-case" for="cat-<?= $categorie['id'] ?>"><?= e($categorie['nom']) ?></label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-12">
            <label for="contenu" class="form-label">Ta critique</label>
            <textarea id="contenu" name="contenu" class="form-control" rows="9" minlength="20" required><?= e($valeurs['contenu']) ?></textarea>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-sr"><?= e($texteBouton) ?></button>
        <a class="btn btn-sr-contour" href="/soundreview/dashboard/index.php">Annuler</a>
    </div>
</form>
