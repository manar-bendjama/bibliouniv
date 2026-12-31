<?php
// Recherche, filtres et pagination : répond en JSON
require __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');

$q = '%' . trim($_GET['q'] ?? '') . '%';
$categorie = (int) ($_GET['categorie'] ?? 0);
$dispo = $_GET['dispo'] ?? '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$parPage = 9;

$where = 'WHERE (l.titre LIKE ? OR l.auteur LIKE ? OR l.isbn LIKE ?)';
$params = [$q, $q, $q];

if ($categorie > 0) {
    $where .= ' AND l.categorie_id = ?';
    $params[] = $categorie;
}
if ($dispo === '1') $where .= ' AND l.nb_disponibles > 0';
if ($dispo === '0') $where .= ' AND l.nb_disponibles = 0';

// 1) Nombre total de résultats, pour calculer le nombre de pages
$req = $pdo->prepare("SELECT COUNT(*) FROM livres l $where");
$req->execute($params);
$total = (int) $req->fetchColumn();
$pages = max(1, (int) ceil($total / $parPage));
$page = min($page, $pages);
$debut = ($page - 1) * $parPage;

// 2) Les 9 livres de la page demandée
$req = $pdo->prepare(
    "SELECT l.id, l.titre, l.auteur, l.couverture, l.categorie_id, l.nb_disponibles, c.nom AS categorie
     FROM livres l JOIN categories c ON c.id = l.categorie_id
     $where ORDER BY l.titre LIMIT $parPage OFFSET $debut"
);
$req->execute($params);

echo json_encode(['livres' => $req->fetchAll(), 'total' => $total, 'pages' => $pages, 'page' => $page]);