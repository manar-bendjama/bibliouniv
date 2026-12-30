<?php
// Répond en JSON : l'e-mail ou le matricule est-il déjà pris ?
require __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');

$champ = $_GET['champ'] ?? '';
if (!in_array($champ, ['email', 'matricule'], true)) {
    echo json_encode(['pris' => false]);
    exit;
}

// $champ vient de la liste ci-dessus, la valeur passe par une requête préparée
$req = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE $champ = ?");
$req->execute([trim($_GET['valeur'] ?? '')]);
echo json_encode(['pris' => $req->fetchColumn() > 0]);