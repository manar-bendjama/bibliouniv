<?php
// Réservation d'un livre (AJAX), toutes les règles sont vérifiées côté serveur
session_start();
require __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');

function repondre(bool $ok, string $message): void
{
    echo json_encode(['ok' => $ok, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SESSION['role'] ?? '') !== 'etudiant') {
    repondre(false, 'Connectez-vous avec un compte étudiant.');
}

$user = $_SESSION['user_id'];
$livre = (int) ($_POST['livre_id'] ?? 0);

function compter(PDO $pdo, string $sql, array $params): int
{
    $req = $pdo->prepare($sql);
    $req->execute($params);
    return (int) $req->fetchColumn();
}

if (!compter($pdo, 'SELECT COUNT(*) FROM livres WHERE id = ? AND nb_disponibles > 0', [$livre])) {
    repondre(false, 'Ce livre n’est pas disponible.');
}
// Règle 1 : pas de réservation en cas de retard
if (compter($pdo, 'SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND date_retour_effective IS NULL AND date_retour_prevue < CURDATE()', [$user])) {
    repondre(false, 'Vous avez un retard : rendez d’abord le livre.');
}
// Règle 2 : pas deux fois le même livre
$deja = compter($pdo, "SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND livre_id = ? AND statut = 'en_attente'", [$user, $livre])
      + compter($pdo, 'SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND livre_id = ? AND date_retour_effective IS NULL', [$user, $livre]);
if ($deja) {
    repondre(false, 'Vous avez déjà réservé ou emprunté ce livre.');
}
// Règle 3 : 3 réservations et emprunts actifs au maximum
$actifs = compter($pdo, "SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND statut = 'en_attente'", [$user])
        + compter($pdo, 'SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND date_retour_effective IS NULL', [$user]);
if ($actifs >= 3) {
    repondre(false, 'Limite atteinte : 3 réservations ou emprunts actifs.');
}

$pdo->prepare('INSERT INTO reservations (utilisateur_id, livre_id) VALUES (?, ?)')->execute([$user, $livre]);
repondre(true, 'Réservation enregistrée. Elle est en attente de validation.');