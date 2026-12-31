<?php
require __DIR__ . '/../includes/garde.php';
exigerRole('admin');
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1 - actif inverse l'état : activé <-> désactivé (jamais un compte admin)
    $pdo->prepare("UPDATE utilisateurs SET actif = 1 - actif WHERE id = ? AND role = 'etudiant'")
        ->execute([(int) ($_POST['id'] ?? 0)]);
    header('Location: etudiants.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$req = $pdo->prepare(
    "SELECT id, nom, prenom, matricule, groupe, email, actif FROM utilisateurs
     WHERE role = 'etudiant' AND (nom LIKE ? OR prenom LIKE ? OR matricule LIKE ? OR email LIKE ?)
     ORDER BY nom, prenom"
);
$req->execute(array_fill(0, 4, "%$q%"));
$etudiants = $req->fetchAll();

$titrePage = 'Étudiants';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/menu_admin.php';
?>
<section class="tableau">
    <h1>Gestion des étudiants</h1>
    <form method="get" class="filtres ajout recherche-simple">
        <input type="search" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Nom, matricule ou e-mail" aria-label="Rechercher">
        <button class="bouton">Rechercher</button>
    </form>
    <?php if (!$etudiants): ?><p>Aucun étudiant trouvé.</p><?php else: ?>
    <div class="defile">
        <table class="table">
            <tr><th>Nom</th><th>Matricule</th><th>Groupe</th><th>E-mail</th><th>Compte</th></tr>
            <?php foreach ($etudiants as $e): ?>
            <tr>
                <td><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?></td>
                <td><?= htmlspecialchars($e['matricule']) ?></td>
                <td><?= htmlspecialchars((string) $e['groupe']) ?></td>
                <td><?= htmlspecialchars($e['email']) ?></td>
                <td>
                    <form method="post" class="actions">
                        <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
                        <?= $e['actif'] ? 'Actif' : 'Désactivé' ?>
                        <button class="<?= $e['actif'] ? 'annuler' : 'modifier' ?>"><?= $e['actif'] ? 'Désactiver' : 'Activer' ?></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>