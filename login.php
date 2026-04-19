<?php
require 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            header("Location: " . ($user['role'] === 'admin' ? 'admin.php' : 'index.php'));
            exit;
        } else {
            $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
}

$page_titre = "Connexion — EliteTech";
require 'header.php';
?>

<div style="display:flex; align-items:center; justify-content:center; padding:56px 20px; flex:1; background:var(--fond);">

    <div style="width:100%; max-width:420px;">

        <h1 class="auth-titre">Connexion</h1>
        <p class="auth-sous">Entrez vos informations pour accéder à la boutique</p>

        <div class="auth-carte">

            <?php if ($erreur): ?>
                <div class="msg msg-err">
                     <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['inscrit'])): ?>
                <div class="msg msg-ok">
                     Compte créé ! Connectez-vous maintenant.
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
                        placeholder="Votre pseudo"
                        required
                        autocomplete="username"
                    >
                </div>

                <div class="champ">
                    <label for="password">Mot de passe</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Votre mot de passe"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="btn-submit">
                     Se connecter
                </button>

            </form>

            <div class="auth-sep">
                Pas encore de compte ? <a href="inscription.php">Créer un compte</a>
            </div>

        </div>

        <p style="text-align:center; margin-top:18px; font-size:13px; color:var(--gris3);">
            <a href="accueil.php" style="color:var(--gris3);">
                 Retour à l'accueil
            </a>
        </p>

    </div>
</div>

<?php require 'footer.php'; ?>
