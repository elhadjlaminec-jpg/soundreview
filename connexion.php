<?php
// Page de connexion : vérifie le pseudo (ou l'email) et le mot de passe,
// puis enregistre l'utilisateur dans $_SESSION['user'].
// Responsable : Membre 2
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Déjà connecté : inutile d'afficher le formulaire
if (estConnecte()) {
    header('Location: /soundreview/index.php');
    exit;
}

$erreur = '';
$identifiant = '';

// Le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $motDePasse  = $_POST['password'] ?? '';

    if ($identifiant === '' || $motDePasse === '') {
        $erreur = 'Merci de remplir tous les champs.';
    } else {
        // Requête préparée : le "?" empêche l'injection SQL
        $requete = $pdo->prepare('SELECT id, pseudo, password, role FROM user WHERE pseudo = ? OR email = ?');
        $requete->execute([$identifiant, $identifiant]);
        $utilisateur = $requete->fetch();

        // password_verify compare le mot de passe tapé avec le hash stocké en base
        if ($utilisateur && password_verify($motDePasse, $utilisateur['password'])) {
            // Nouvel identifiant de session (protection contre le vol de session)
            session_regenerate_id(true);

            // On garde en session seulement ce dont on a besoin (jamais le mot de passe)
            $_SESSION['user'] = [
                'id'     => (int) $utilisateur['id'],
                'pseudo' => $utilisateur['pseudo'],
                'role'   => (int) $utilisateur['role'],
            ];
            header('Location: /soundreview/index.php');
            exit;
        }

        // Message volontairement vague : on ne dit pas si c'est le pseudo ou le mot de passe qui est faux
        $erreur = 'Identifiant ou mot de passe incorrect.';
    }
}

$titre = 'Connexion';
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <h1 class="h3 mb-4">Connexion</h1>

        <?php if (isset($_GET['inscrit'])): ?>
            <div class="alert alert-success">Compte créé ! Tu peux maintenant te connecter.</div>
        <?php endif; ?>

        <?php if ($erreur): ?>
            <div class="alert alert-danger"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form method="post" class="card p-4">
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

        <p class="mt-3 text-muted-sr small">
            Pas encore de compte ? <a href="/soundreview/inscription.php">Créer un compte</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
