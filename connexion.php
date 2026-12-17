<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (estConnecte()) {
    header('Location: /soundreview/index.php');
    exit;
}

$erreur = '';
$identifiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigerCsrf('/soundreview/connexion.php');
    $identifiant = trim($_POST['identifiant'] ?? '');
    $motDePasse  = $_POST['password'] ?? '';

    if ($identifiant === '' || $motDePasse === '') {
        $erreur = 'Merci de remplir tous les champs.';
    } else {

        $requete = $pdo->prepare('SELECT id, pseudo, password, role FROM user WHERE pseudo = ? OR email = ?');
        $requete->execute([$identifiant, $identifiant]);
        $utilisateur = $requete->fetch();

        if ($utilisateur && password_verify($motDePasse, $utilisateur['password'])) {

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id'     => (int) $utilisateur['id'],
                'pseudo' => $utilisateur['pseudo'],
                'role'   => (int) $utilisateur['role'],
            ];
            header('Location: /soundreview/index.php');
            exit;
        }

        $erreur = 'Identifiant ou mot de passe incorrect.';
    }
}

$titre = 'Connexion';
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-4 pt-4">
        <h1 class="h2 mb-4 text-center">Connexion</h1>

        <?php if (isset($_GET['inscrit'])): ?>
            <div class="alert alert-success">Compte créé ! Tu peux maintenant te connecter.</div>
        <?php endif; ?>

        <?php if ($erreur): ?>
            <div class="alert alert-danger"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form method="post" class="sr-formulaire">
            <?= champCsrf() ?>
            <div class="mb-3">
                <label for="identifiant" class="form-label">Pseudo ou email</label>
                <input type="text" id="identifiant" name="identifiant" class="form-control"
                       value="<?= e($identifiant) ?>" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-sr w-100">Se connecter</button>
        </form>

        <p class="mt-3 text-muted-sr small text-center">
            Pas encore de compte ? <a href="/soundreview/inscription.php">Créer un compte</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
