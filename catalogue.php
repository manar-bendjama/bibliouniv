<?php
require 'includes/db.php';
$categories = $pdo->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();

$titrePage = 'Catalogue';
require 'includes/header.php';

// Valeurs reçues de la page d'accueil, transmises à React
$depart = [
    'q' => $_GET['q'] ?? '',
    'categorie' => (string) ($_GET['categorie'] ?? ''),
    'categories' => $categories,
];
?>
<section class="nouveautes">
    <h1>Catalogue des livres</h1>
    <div id="catalogue" data-depart="<?= htmlspecialchars(json_encode($depart)) ?>"></div>
</section>
<script src="https://cdn.jsdelivr.net/npm/react@18.3.1/umd/react.production.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/react-dom@18.3.1/umd/react-dom.production.min.js"></script>
<script src="assets/js/catalogue.js"></script>
<?php require 'includes/footer.php'; ?>