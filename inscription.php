<?php
require 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$username || !$password || !$password2) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (strlen($username) < 3) {
        $erreur = "Le nom d'utilisateur doit faire au moins 3 caractères.";
    } elseif (strlen($password) < 6) {
        $erreur = "Le mot de passe doit faire au moins 6 caractères.";
    } elseif ($password !== $password2) {
        $erreur = "Les deux mots de passe ne correspondent pas.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $check->execute([$username]);
        if ($check->fetch()) {
            $erreur = "Ce nom d'utilisateur est déjà utilisé. Choisissez-en un autre.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'client')")
                ->execute([$username, $hash]);
            header("Location: login.php?inscrit=1");
            exit;
        }
    }
}

$page_titre = "Créer un compte — EliteTech";
require 'header.php';
?>

<div class="auth-page-wrapper">

    <div class="auth-box">

        <h1 class="auth-titre">Créer un compte</h1>
        <p class="auth-sous">Rejoignez la boutique EliteTech gratuitement</p>

        <div class="auth-carte">

            <?php if ($erreur): ?>
                <div class="msg msg-err">
                     <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="champ">
                    <label for="username">Nom d'utilisateur</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                        placeholder="Minimum 3 caractères"
                        required
                        autocomplete="username"
                    >
                    <small>Ce nom sera visible dans la boutique.</small>
                </div>

                <div class="champ">
                    <label for="password">Mot de passe</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimum 6 caractères"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <div class="champ">
                    <label for="password2">Confirmer le mot de passe</label>
                    <input
                        type="password"
                        id="password2"
                        name="password2"
                        placeholder="Répétez votre mot de passe"
                        required
                        autocomplete="new-password"
                    >
                </div>

                 <button type="submit" class="btn btn-or btn-full">
                     Créer mon compte
                 </button>

            </form>

            <div class="auth-sep">
                Déjà un compte ? <a href="login.php">Se connecter</a>
            </div>

        </div>

        <p class="auth-footer-note">
            <a href="accueil.php" class="muted-link">Retour à l'accueil</a>
        </p>

    </div>
</div>

<?php require 'footer.php'; ?>
