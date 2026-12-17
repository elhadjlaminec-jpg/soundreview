<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

exigerRole(ROLE_ADMIN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf('/soundreview/admin/utilisateurs.php');
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id === $_SESSION['user']['id']) {
        ajouterMessage('Tu ne peux pas modifier ou supprimer ton propre compte ici.', 'danger');
    } elseif ($action === 'role') {
        $role = (int) ($_POST['role'] ?? 0);
        if (in_array($role, [ROLE_UTILISATEUR, ROLE_CRITIQUE, ROLE_ADMIN])) {
            $pdo->prepare('UPDATE user SET role = ? WHERE id = ?')->execute([$role, $id]);
            ajouterMessage('Rôle mis à jour.');
        }
    } elseif ($action === 'supprimer') {
        $pdo->prepare('DELETE FROM user WHERE id = ?')->execute([$id]);
        ajouterMessage('Utilisateur supprimé, ainsi que ses critiques et ses likes.');
    }

    header('Location: /soundreview/admin/utilisateurs.php');
    exit;
}

$utilisateurs = $pdo->query(
    "SELECT u.id, u.pseudo, u.email, u.role,
            (SELECT COUNT(*) FROM critique c WHERE c.id_user = u.id) AS nb_critiques
     FROM user u
     ORDER BY u.role DESC, u.pseudo"
)->fetchAll();

$titre = 'Gérer les utilisateurs';
require __DIR__ . '/../includes/header.php';
?>

<a class="sr-lien-discret small d-inline-block mb-3" href="/soundreview/admin/index.php">
    <i class="bi bi-chevron-left"></i> Administration
</a>
<h1 class="h2 mb-4">Gérer les utilisateurs</h1>

<div class="table-responsive">
    <table class="table table-sr table-hover">
        <thead>
            <tr>
                <th>Pseudo</th>
                <th>Email</th>
                <th>Critiques</th>
                <th>Rôle</th>
                <th class="text-end">Supprimer</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $utilisateur): ?>
                <?php $moi = $utilisateur['id'] == $_SESSION['user']['id']; ?>
                <tr>
                    <td>
                        <span class="sr-avatar me-2"><?= e(mb_strtoupper(mb_substr($utilisateur['pseudo'], 0, 1))) ?></span>
                        <span class="fw-bold"><?= e($utilisateur['pseudo']) ?></span>
                        <?php if ($moi): ?><span class="small text-muted-sr">(toi)</span><?php endif; ?>
                    </td>
                    <td class="text-muted-sr"><?= e($utilisateur['email']) ?></td>
                    <td><?= $utilisateur['nb_critiques'] ?></td>
                    <td>
                        <?php if ($moi): ?>
                            <span class="badge sr-role sr-role-<?= $utilisateur['role'] ?>"><?= nomRole($utilisateur['role']) ?></span>
                        <?php else: ?>
                            <form method="post" class="d-flex gap-2">
                                <?= champCsrf() ?>
                                <input type="hidden" name="id" value="<?= $utilisateur['id'] ?>">
                                <input type="hidden" name="action" value="role">
                                <select name="role" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                                    <?php foreach ([ROLE_UTILISATEUR, ROLE_CRITIQUE, ROLE_ADMIN] as $role): ?>
                                        <option value="<?= $role ?>" <?= $role == $utilisateur['role'] ? 'selected' : '' ?>><?= nomRole($role) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <?php if (!$moi): ?>
                            <form method="post" onsubmit="return confirm('Supprimer ce compte et toutes ses critiques ?');">
                                <?= champCsrf() ?>
                                <input type="hidden" name="id" value="<?= $utilisateur['id'] ?>">
                                <input type="hidden" name="action" value="supprimer">
                                <button type="submit" class="btn sr-btn-icone sr-btn-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
