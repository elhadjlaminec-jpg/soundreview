<?php
// Page d'inscription : crée un compte avec le rôle 1 (utilisateur) par défaut.
// Le mot de passe est haché avec password_hash() avant d'être enregistré.
// Responsable : Membre 2
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (estConnecte()) {
    header('Location: /soundreview/index.php');
    exit;
}

$erreurs = [];
$pseudo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo       = trim($_POST['pseudo'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $motDePasse   = $_POST['password'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    // 1. Vérification des champs
    if (strlen($pseudo) < 3 || strlen($pseudo) > 50) {
        $erreurs[] = 'Le pseudo doit faire entre 3 et 50 caractères.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email n'est pas valide.";
    }
    if (strlen($motDePasse) < 8) {
        $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
    }
    if ($motDePasse !== $confirmation) {
        $erreurs[] = 'Les deux mots de passe ne sont pas identiques.';
    }

    // 2. Le pseudo ou l'email sont-ils déjà pris ?
    if (empty($erreurs)) {
        $requete = $pdo->prepare('SELECT COUNT(*) FROM user WHERE pseudo = ? OR email = ?');
        $requete->execute([$pseudo, $email]);
        if ($requete->fetchColumn() > 0) {
            $erreurs[] = 'Ce pseudo ou cet email est déjà utilisé.';
        }
    }

    // 3. Tout est bon : on enregistre le compte
    if (empty($erreurs)) {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
        $requete = $pdo->prepare('INSERT INTO user (pseudo, email, password, role) VALUES (?, ?, ?, ?)');
        $requete->execute([$pseudo, $email, $hash, ROLE_UTILISATEUR]);

        // Redirection vers la connexion avec un message de succès
        header('Location: /soundreview/connexion.php?inscrit=1');
        exit;
    }
}

$titre = 'Créer un compte';
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <h1 class="h3 mb-4">Créer un compte</h1>

        <?php if ($erreurs): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" class="card p-4">
            <div class="mb-3">
                <label for="pseudo" class="form-label">Pseudo</label>
                <input type="text" id="pseudo" name="pseudo" class="form-control"
                       value="<?= e($pseudo) ?>" minlength="3" maxlength="50" required autofocus>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?= e($email) ?>" maxlength="150" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe (8 caractères minimum)</label>
                <input type="password" id="password" name="password" class="form-control" minlength="8" required>
            </div>
            <div class="mb-3">
                <label for="confirmation" class="form-label">Confirmer le mot de passe</label>
                <input type="password" id="confirmation" name="confirmation" class="form-control" minlength="8" required>
            </div>
            <button type="submit" class="btn btn-sr w-100">Créer mon compte</button>
        </form>

        <p class="mt-3 text-muted-sr small">
            Déjà inscrit ? <a href="/soundreview/connexion.php">Se connecter</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
