<?php
session_start();
require __DIR__ . '/../includes/db.php';

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $req = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ?');
    $req->execute([$email]);
    $user = $req->fetch();

    if (!$user || !password_verify($_POST['mot_de_passe'] ?? '', $user['mot_de_passe'])) {
        $erreur = 'E-mail ou mot de passe incorrect.';
    } elseif (!$user['actif']) {
        $erreur = 'Ce compte est désactivé. Contactez la bibliothèque.';
    } else {
        session_regenerate_id(true);   // nouvel identifiant de session après connexion
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['prenom'] = $user['prenom'];
        $dossier = $user['role'] === 'admin' ? 'admin' : 'etudiant';
        header("Location: ../$dossier/dashboard.php");
        exit;
    }
}

$titrePage = 'Se connecter';
require __DIR__ . '/../includes/header.php';
?>
<section class="formulaire">
    <h1>Se connecter</h1>
    <?php if (isset($_GET['inscrit'])): ?><p class="succes">Compte créé. Vous pouvez vous connecter.</p><?php endif; ?>
    <?php if ($erreur): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
    <form method="post">
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" value="<?= htmlspecialchars($email) ?>" required>
        <label for="mot_de_passe">Mot de passe</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password" required>
        <button class="bouton" type="submit">Se connecter</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>