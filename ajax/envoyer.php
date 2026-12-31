<?php
// Enregistre un message du formulaire de contact (AJAX)
require __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');

function repondre(bool $ok, string $message): void
{
    echo json_encode(['ok' => $ok, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') repondre(false, 'Requête non autorisée.');

$nom = trim($_POST['nom'] ?? '');
$email = trim($_POST['email'] ?? '');
$sujet = trim($_POST['sujet'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validation côté serveur
if ($nom === '' || $sujet === '' || $message === '') repondre(false, 'Tous les champs sont obligatoires.');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) repondre(false, 'Adresse e-mail non valide.');

$pdo->prepare('INSERT INTO messages (nom, email, sujet, message) VALUES (?, ?, ?, ?)')
    ->execute([$nom, $email, $sujet, $message]);

repondre(true, 'Message envoyé. La bibliothèque vous répondra par e-mail.');