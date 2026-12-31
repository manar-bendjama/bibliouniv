<?php
require __DIR__ . '/../includes/garde.php';
exigerRole('admin');
require __DIR__ . '/../includes/db.php';

$s = $pdo->query(
    "SELECT
        (SELECT COUNT(*) FROM livres) AS livres,
        (SELECT COUNT(*) FROM utilisateurs WHERE role = 'etudiant') AS etudiants,
        (SELECT COUNT(*) FROM emprunts WHERE date_retour_effective IS NULL) AS emprunts,
        (SELECT COUNT(*) FROM emprunts WHERE date_retour_effective IS NULL AND date_retour_prevue < CURDATE()) AS retards,
        (SELECT COUNT(*) FROM reservations WHERE statut = 'en_attente') AS attente"
)->fetch();

// Données du graphique : emprunts par catégorie
$graphique = $pdo->query(
    'SELECT c.nom, COUNT(e.id) AS total
     FROM categories c
     LEFT JOIN livres l ON l.categorie_id = c.id
     LEFT JOIN emprunts e ON e.livre_id = l.id
     GROUP BY c.id, c.nom ORDER BY c.nom'
)->fetchAll();

$titrePage = 'Administration';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/menu_admin.php';
?>
<section class="tableau">
    <h1>Tableau de bord</h1>
    <ul class="compteurs">
        <li class="c-bleu"><b><?= (int) $s['livres'] ?></b> Livres</li>
        <li class="c-vert"><b><?= (int) $s['etudiants'] ?></b> Étudiants</li>
        <li class="c-bleu"><b><?= (int) $s['emprunts'] ?></b> Emprunts en cours</li>
        <li class="c-rouge"><b><?= (int) $s['retards'] ?></b> Retards</li>
        <li class="c-ambre"><b><?= (int) $s['attente'] ?></b> Réservations en attente</li>
    </ul>
    <div class="graphique">
        <h2>Emprunts par catégorie</h2>
        <canvas id="graphe" data-valeurs="<?= htmlspecialchars(json_encode($graphique)) ?>"></canvas>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script src="<?= $base ?>assets/js/graphique.js"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>