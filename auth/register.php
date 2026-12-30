<?php
require __DIR__ . '/../includes/db.php';

$erreurs = [];
$champs = ['nom' => '', 'prenom' => '', 'matricule' => '', 'groupe' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($champs as $cle => $v) $champs[$cle] = trim($_POST[$cle] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';

    // Validation côté serveur
    if (in_array('', $champs, true)) $erreurs[] = 'Tous les champs sont obligatoires.';
    if (!filter_var($champs['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Adresse e-mail non valide.';
    if (strlen($mdp) < 8) $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    if ($mdp !== ($_POST['confirmation'] ?? '')) $erreurs[] = 'Les deux mots de passe sont différents.';

    if (!$erreurs) {
        $req = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = ? OR matricule = ?');
        $req->execute([$champs['email'], $champs['matricule']]);
        if ($req->fetch()) $erreurs[] = 'Cet e-mail ou ce matricule est déjà utilisé.';
    }

    if (!$erreurs) {
        $req = $pdo->prepare(
            'INSERT INTO utilisateurs (nom, prenom, matricule, groupe, email, mot_de_passe)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $req->execute([...array_values($champs), password_hash($mdp, PASSWORD_DEFAULT)]);
        header('Location: login.php?inscrit=1');
        exit;
    }
}

$titrePage = 'Créer un compte';
require __DIR__ . '/../includes/header.php';
$libelles = ['nom' => 'Nom', 'prenom' => 'Prénom', 'matricule' => 'Matricule', 'groupe' => 'Groupe', 'email' => 'E-mail'];
?>
<section class="formulaire">
    <h1>Créer un compte</h1>
    <?php foreach ($erreurs as $e): ?><p class="erreur"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" id="inscription">
        <?php foreach ($libelles as $nom => $libelle): ?>
            <label for="<?= $nom ?>"><?= $libelle ?></label>
            <input id="<?= $nom ?>" name="<?= $nom ?>" type="<?= $nom === 'email' ? 'email' : 'text' ?>"
                   value="<?= htmlspecialchars($champs[$nom]) ?>" required>
            <small id="msg-<?= $nom ?>"></small>
        <?php endforeach; ?>
        <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password" minlength="8" required>
        <label for="confirmation">Confirmer le mot de passe</label>
        <input id="confirmation" name="confirmation" type="password" required>
        <small id="msg-confirmation"></small>
        <button class="bouton" type="submit">Créer mon compte</button>
    </form>
</section>
<script src="<?= $base ?>assets/js/register.js"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>