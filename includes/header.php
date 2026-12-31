<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$base = '/bibliouniv/';
$role = $_SESSION['role'] ?? null;   // null = visiteur

// Ajoute la classe "actif" au lien de la page affichée
function actif(string $page): string
{
    return str_ends_with($_SERVER['SCRIPT_NAME'], $page) ? 'class="actif"' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage ?? 'BiblioUniv') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body>
<header class="entete">
    <a class="logo" href="<?= $base ?>index.php">
        <svg width="38" height="38" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5c3-1.500 6-1.500 9 .5 3-2 6-2 9-.5v13c-3-1.500-6-1.500-9 .5-3-2-6-2-9-.5zM12 5.500v13"/></svg>
        BiblioUniv
    </a>
    <button class="menu" type="button" aria-expanded="false"
            onclick="this.setAttribute('aria-expanded', document.querySelector('.entete nav').classList.toggle('ouvert'))">Menu</button>
    <nav>
        <a <?= actif('/bibliouniv/index.php') ?> href="<?= $base ?>index.php">Accueil</a>
        <a <?= actif('/catalogue.php') ?> href="<?= $base ?>catalogue.php">Catalogue</a>
        <a <?= actif('/contact.php') ?> href="<?= $base ?>contact.php">Contact</a>
        <?php if ($role): ?>
            <a <?= actif('/dashboard.php') ?> href="<?= $base . ($role === 'admin' ? 'admin' : 'etudiant') ?>/dashboard.php">Mon espace</a>
            <a class="bouton" href="<?= $base ?>auth/logout.php">Se déconnecter</a>
        <?php else: ?>
            <a <?= actif('/login.php') ?> href="<?= $base ?>auth/login.php">Se connecter</a>
            <a class="bouton" href="<?= $base ?>auth/register.php">Créer un compte</a>
        <?php endif; ?>
    </nav>
</header>
<main>