<?php
require __DIR__ . '/../includes/garde.php';
exigerRole('etudiant');
require __DIR__ . '/../includes/db.php';

// Annulation : seulement ma réservation, et seulement si elle est en attente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $req = $pdo->prepare(
        "UPDATE reservations SET statut = 'annulee'
         WHERE id = ? AND utilisateur_id = ? AND statut = 'en_attente'"
    );
    $req->execute([(int) ($_POST['annuler'] ?? 0), $_SESSION['user_id']]);
    header('Location: dashboard.php');
    exit;
}

// Compte les lignes de cet étudiant seulement
function compter(PDO $pdo, string $sql): int
{
    $req = $pdo->prepare($sql);
    $req->execute([$_SESSION['user_id']]);
    return (int) $req->fetchColumn();
}

$enCours = compter($pdo, 'SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND date_retour_effective IS NULL');
$attente = compter($pdo, "SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND statut = 'en_attente'");
$retards = compter($pdo, 'SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND date_retour_effective IS NULL AND date_retour_prevue < CURDATE()');

// Les emprunts en cours, avec le nombre de jours restants
$req = $pdo->prepare(
    'SELECT l.titre, l.auteur, e.date_retour_prevue,
            DATEDIFF(e.date_retour_prevue, CURDATE()) AS jours
     FROM emprunts e JOIN livres l ON l.id = e.livre_id
     WHERE e.utilisateur_id = ? AND e.date_retour_effective IS NULL
     ORDER BY e.date_retour_prevue'
);
$req->execute([$_SESSION['user_id']]);
$emprunts = $req->fetchAll();
$places = max(0, 3 - $enCours - $attente);   // règle des 3 actifs

$req = $pdo->prepare(
    "SELECT r.id, r.date_reservation, l.titre, l.auteur
     FROM reservations r JOIN livres l ON l.id = r.livre_id
     WHERE r.utilisateur_id = ? AND r.statut = 'en_attente'
     ORDER BY r.date_reservation DESC"
);
$req->execute([$_SESSION['user_id']]);
$reservations = $req->fetchAll();

$titrePage = 'Mon espace';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/menu_etudiant.php';
?>
<section class="bienvenue">
    <div>
        <h1>Bonjour <?= htmlspecialchars($_SESSION['prenom']) ?></h1>
        <?php if ($retards): ?>
            <p>Vous avez un retard. Rendez le livre pour pouvoir réserver de nouveau.</p>
        <?php else: ?>
            <p><?= $places ? "Vous pouvez encore réserver $places livre(s)." : 'Vous avez atteint la limite de 3 livres (emprunts et réservations).' ?></p>
        <?php endif; ?>
    </div>
    <a class="bouton" href="../catalogue.php">Parcourir le catalogue</a>
</section>

<section class="tableau">
    <ul class="compteurs">
        <li class="c-bleu"><svg viewBox="0 0 24 24" width="30" height="30" aria-hidden="true"><path d="M3 5c3-1.5 6-1.5 9 .5 3-2 6-2 9-.5v13c-3-1.5-6-1.5-9 .5-3-2-6-2-9-.5zM12 5.5v13"/></svg><b><?= $enCours ?></b> Emprunts en cours</li>
        <li class="c-ambre"><svg viewBox="0 0 24 24" width="30" height="30" aria-hidden="true"><path d="M6 3h12v18l-6-4-6 4z"/></svg><b><?= $attente ?></b> Réservations en attente</li>
        <li class="<?= $retards ? 'c-rouge' : 'c-vert' ?>"><svg viewBox="0 0 24 24" width="30" height="30" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7v5l3 2"/></svg><b><?= $retards ?></b> Retards</li>
    </ul>

    <h2>Mes réservations en attente</h2>
    <?php if (!$reservations): ?><p>Aucune réservation en attente.</p><?php endif; ?>
    <ul class="prets attente">
        <?php foreach ($reservations as $r): ?>
        <li>
            <div>
                <strong><?= htmlspecialchars($r['titre']) ?></strong>
                <span><?= htmlspecialchars($r['auteur']) ?>, réservé le <?= date('d/m/Y', strtotime($r['date_reservation'])) ?></span>
            </div>
            <form method="post" onsubmit="return confirm('Annuler cette réservation ?')">
                <button class="annuler" name="annuler" value="<?= (int) $r['id'] ?>">Annuler</button>
            </form>
        </li>
        <?php endforeach; ?>
    </ul>

    <h2>À rendre</h2>
    <?php if (!$emprunts): ?><p>Aucun emprunt en cours. Choisissez un livre dans le catalogue.</p><?php endif; ?>
    <ul class="prets">
        <?php foreach ($emprunts as $e): $tard = $e['jours'] < 0; ?>
        <li class="<?= $tard ? 'tard' : '' ?>">
            <div>
                <strong><?= htmlspecialchars($e['titre']) ?></strong>
                <span><?= htmlspecialchars($e['auteur']) ?></span>
            </div>
            <div>
                <strong><?= $tard ? abs($e['jours']) . ' jour(s) de retard' : $e['jours'] . ' jour(s) restants' ?></strong>
                <span>Retour prévu le <?= date('d/m/Y', strtotime($e['date_retour_prevue'])) ?></span>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>