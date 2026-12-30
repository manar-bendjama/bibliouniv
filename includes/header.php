<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$base = '/bibliouniv/';
$role = $_SESSION['role'] ?? null;   // null = visiteur
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage ?? 'BiblioUniv') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<header class="entete">
    <a class="logo" href="<?= $base ?>index.php">BiblioUniv</a>
    <nav>
        <a href="<?= $base ?>catalogue.php">Catalogue</a>
        <a href="<?= $base ?>contact.php">Contact</a>
        <?php if ($role): ?>
            <a href="<?= $base . ($role === 'admin' ? 'admin' : 'etudiant') ?>/dashboard.php">Mon espace</a>
            <a href="<?= $base ?>auth/logout.php">Se déconnecter</a>
        <?php else: ?>
            <a href="<?= $base ?>auth/login.php">Se connecter</a>
            <a class="bouton" href="<?= $base ?>auth/register.php">Créer un compte</a>
        <?php endif; ?>
    </nav>
</header>
<main>