<?php
require __DIR__ . '/../includes/garde.php';
exigerRole('admin');
require __DIR__ . '/../includes/db.php';

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();   // tout réussit, ou rien ne change
    $req = $pdo->prepare("SELECT * FROM reservations WHERE id = ? AND statut = 'en_attente' FOR UPDATE");
    $req->execute([(int) ($_POST['id'] ?? 0)]);
    $r = $req->fetch();

    if (!$r) {
        $erreur = 'Cette réservation n’est plus en attente.';
    } elseif (isset($_POST['refuser'])) {
        $pdo->prepare("UPDATE reservations SET statut = 'refusee' WHERE id = ?")->execute([$r['id']]);
    } else {
        // Validation : un exemplaire en moins, puis un emprunt de 14 jours
        $maj = $pdo->prepare('UPDATE livres SET nb_disponibles = nb_disponibles - 1 WHERE id = ? AND nb_disponibles > 0');
        $maj->execute([$r['livre_id']]);
        if ($maj->rowCount() === 0) {
            $erreur = 'Aucun exemplaire disponible.';
        } else {
            $pdo->prepare("UPDATE reservations SET statut = 'validee' WHERE id = ?")->execute([$r['id']]);
            $pdo->prepare('INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue)
                           VALUES (?, ?, CURDATE(), CURDATE() + INTERVAL 14 DAY)')
                ->execute([$r['utilisateur_id'], $r['livre_id']]);
        }
    }

    if ($erreur) {
        $pdo->rollBack();
    } else {
        $pdo->commit();
        header('Location: reservations.php');
        exit;
    }
}

$reservations = $pdo->query(
    "SELECT r.id, r.date_reservation, l.titre, l.nb_disponibles, u.nom, u.prenom, u.matricule
     FROM reservations r
     JOIN livres l ON l.id = r.livre_id
     JOIN utilisateurs u ON u.id = r.utilisateur_id
     WHERE r.statut = 'en_attente' ORDER BY r.date_reservation"
)->fetchAll();

$titrePage = 'Réservations';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/menu_admin.php';
?>
<section class="tableau">
    <h1>Réservations en attente</h1>
    <?php if ($erreur): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
    <?php if (!$reservations): ?><p>Aucune réservation à traiter.</p><?php else: ?>
    <div class="defile">
        <table class="table">
            <tr><th>Étudiant</th><th>Livre</th><th>Demandée le</th><th>Disponibles</th><th>Actions</th></tr>
            <?php foreach ($reservations as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['prenom'] . ' ' . $r['nom'] . ' (' . $r['matricule'] . ')') ?></td>
                <td><?= htmlspecialchars($r['titre']) ?></td>
                <td><?= date('d/m/Y', strtotime($r['date_reservation'])) ?></td>
                <td><?= (int) $r['nb_disponibles'] ?></td>
                <td>
                    <form method="post" class="actions">
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button class="modifier" name="valider">Valider</button>
                        <button class="annuler" name="refuser">Refuser</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>