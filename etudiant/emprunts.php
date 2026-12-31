<?php
require __DIR__ . '/../includes/garde.php';
exigerRole('etudiant');
require __DIR__ . '/../includes/db.php';

$req = $pdo->prepare(
    'SELECT l.titre, e.date_emprunt, e.date_retour_prevue, e.date_retour_effective,
            (e.date_retour_effective IS NULL AND e.date_retour_prevue < CURDATE()) AS retard
     FROM emprunts e JOIN livres l ON l.id = e.livre_id
     WHERE e.utilisateur_id = ? ORDER BY e.date_emprunt DESC'
);
$req->execute([$_SESSION['user_id']]);
$emprunts = $req->fetchAll();

$titrePage = 'Mes emprunts';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/menu_etudiant.php';
$jour = fn($d) => $d ? date('d/m/Y', strtotime($d)) : '-';
?>
<section>
    <h1>Mes emprunts et historique</h1>
    <?php if (!$emprunts): ?><p>Vous n’avez pas encore emprunté de livre.</p><?php else: ?>
    <div class="defile">
        <table class="table">
            <tr><th>Livre</th><th>Emprunté le</th><th>Retour prévu</th><th>Rendu le</th><th>État</th></tr>
            <?php foreach ($emprunts as $e): ?>
            <tr class="<?= $e['retard'] ? 'tard' : '' ?>">
                <td><?= htmlspecialchars($e['titre']) ?></td>
                <td><?= $jour($e['date_emprunt']) ?></td>
                <td><?= $jour($e['date_retour_prevue']) ?></td>
                <td><?= $jour($e['date_retour_effective']) ?></td>
                <td><?= $e['date_retour_effective'] ? 'Rendu' : ($e['retard'] ? 'En retard' : 'En cours') ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>