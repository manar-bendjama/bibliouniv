<?php
require __DIR__ . '/../includes/garde.php';
exigerRole('admin');
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();
    $req = $pdo->prepare('SELECT * FROM emprunts WHERE id = ? AND date_retour_effective IS NULL FOR UPDATE');
    $req->execute([(int) ($_POST['id'] ?? 0)]);
    if ($e = $req->fetch()) {
        // Retour : on clôt l'emprunt et l'exemplaire redevient disponible
        $pdo->prepare("UPDATE emprunts SET date_retour_effective = CURDATE(), statut = 'rendu' WHERE id = ?")
            ->execute([$e['id']]);
        $pdo->prepare('UPDATE livres SET nb_disponibles = nb_disponibles + 1 WHERE id = ?')
            ->execute([$e['livre_id']]);
    }
    $pdo->commit();
    header('Location: emprunts.php');
    exit;
}

$emprunts = $pdo->query(
    'SELECT e.id, e.date_emprunt, e.date_retour_prevue, e.date_retour_effective, l.titre, u.nom, u.prenom,
            (e.date_retour_effective IS NULL AND e.date_retour_prevue < CURDATE()) AS retard
     FROM emprunts e
     JOIN livres l ON l.id = e.livre_id
     JOIN utilisateurs u ON u.id = e.utilisateur_id
     ORDER BY e.date_retour_effective IS NOT NULL, e.date_retour_prevue'
)->fetchAll();

$titrePage = 'Emprunts';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/menu_admin.php';
$jour = fn($d) => date('d/m/Y', strtotime($d));
?>
<section class="tableau">
    <h1>Emprunts et retours</h1>
    <div class="defile">
        <table class="table">
            <tr><th>Étudiant</th><th>Livre</th><th>Emprunté le</th><th>Retour prévu</th><th>État</th></tr>
            <?php foreach ($emprunts as $e): ?>
            <tr class="<?= $e['retard'] ? 'tard' : '' ?>">
                <td><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?></td>
                <td><?= htmlspecialchars($e['titre']) ?></td>
                <td><?= $jour($e['date_emprunt']) ?></td>
                <td><?= $jour($e['date_retour_prevue']) ?></td>
                <td>
                    <?php if ($e['date_retour_effective']): ?>
                        Rendu le <?= $jour($e['date_retour_effective']) ?>
                    <?php else: ?>
                        <form method="post" class="actions">
                            <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
                            <?= $e['retard'] ? 'En retard' : 'En cours' ?>
                            <button class="modifier">Enregistrer le retour</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>