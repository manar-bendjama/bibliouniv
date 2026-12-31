<?php
require __DIR__ . '/../includes/garde.php';
exigerRole('etudiant');
require __DIR__ . '/../includes/db.php';

$id = $_SESSION['user_id'];
$message = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $groupe = trim($_POST['groupe'] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';

    if ($nom === '' || $prenom === '') {
        $erreur = 'Le nom et le prénom sont obligatoires.';
    } elseif ($mdp !== '' && strlen($mdp) < 8) {
        $erreur = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
    } else {
        $pdo->prepare('UPDATE utilisateurs SET nom = ?, prenom = ?, groupe = ? WHERE id = ?')
            ->execute([$nom, $prenom, $groupe, $id]);
        if ($mdp !== '') {
            $pdo->prepare('UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?')
                ->execute([password_hash($mdp, PASSWORD_DEFAULT), $id]);
        }
        $_SESSION['prenom'] = $prenom;
        $message = 'Profil mis à jour.';
    }
}

$req = $pdo->prepare('SELECT nom, prenom, groupe, email, matricule FROM utilisateurs WHERE id = ?');
$req->execute([$id]);
$user = $req->fetch();

$titrePage = 'Mon profil';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/menu_etudiant.php';
?>
<section class="formulaire">
    <h1>Mon profil</h1>
    <p><?= htmlspecialchars($user['email']) ?>, matricule <?= htmlspecialchars($user['matricule']) ?></p>
    <?php if ($message): ?><p class="succes"><?= $message ?></p><?php endif; ?>
    <?php if ($erreur): ?><p class="erreur"><?= $erreur ?></p><?php endif; ?>
    <form method="post">
        <label for="nom">Nom</label>
        <input id="nom" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
        <label for="prenom">Prénom</label>
        <input id="prenom" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
        <label for="groupe">Groupe</label>
        <input id="groupe" name="groupe" value="<?= htmlspecialchars((string) $user['groupe']) ?>">
        <label for="mot_de_passe">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password" minlength="8">
        <button class="bouton" type="submit">Enregistrer</button>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>