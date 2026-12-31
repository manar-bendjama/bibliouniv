<?php
// Suppression d'un livre (AJAX), réservée à l'administrateur
session_start();
require __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');

function repondre(bool $ok, string $message): void
{
    echo json_encode(['ok' => $ok, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SESSION['role'] ?? '') !== 'admin') {
    repondre(false, 'Action non autorisée.');
}

$id = (int) ($_POST['id'] ?? 0);
$req = $pdo->prepare('SELECT couverture FROM livres WHERE id = ?');
$req->execute([$id]);
$livre = $req->fetch();
if (!$livre) repondre(false, 'Livre introuvable.');

try {
    $pdo->prepare('DELETE FROM livres WHERE id = ?')->execute([$id]);
} catch (PDOException $e) {
    if ($e->getCode() !== '23000') throw $e;
    repondre(false, 'Impossible : ce livre a des réservations ou des emprunts enregistrés.');
}

if ($livre['couverture']) @unlink(__DIR__ . '/../assets/uploads/' . $livre['couverture']);
repondre(true, 'Livre supprimé.');