<?php
require __DIR__ . '/../includes/garde.php';
exigerRole('admin');
require __DIR__ . '/../includes/db.php';

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    try {
        if (isset($_POST['supprimer'])) {
            $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
        } elseif ($nom === '') {
            $erreur = 'Le nom est obligatoire.';
        } elseif ($id > 0) {
            $pdo->prepare('UPDATE categories SET nom = ?, description = ? WHERE id = ?')
                ->execute([$nom, $description, $id]);
        } else {
            $pdo->prepare('INSERT INTO categories (nom, description) VALUES (?, ?)')
                ->execute([$nom, $description]);
        }
    } catch (PDOException $e) {
        // 23000 : nom déjà utilisé, ou catégorie qui contient encore des livres
        if ($e->getCode() !== '23000') throw $e;
        $erreur = isset($_POST['supprimer'])
            ? 'Impossible : cette catégorie contient des livres.'
            : 'Ce nom de catégorie existe déjà.';
    }
    if (!$erreur) {
        header('Location: categories.php');
        exit;
    }
}

// Catégorie à modifier (lien « Modifier »)
$edition = ['id' => 0, 'nom' => '', 'description' => ''];
if (isset($_GET['modifier'])) {
    $req = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $req->execute([(int) $_GET['modifier']]);
    $edition = $req->fetch() ?: $edition;
}

$categories = $pdo->query(
    'SELECT c.id, c.nom, c.description, COUNT(l.id) AS total
     FROM categories c LEFT JOIN livres l ON l.categorie_id = c.id
     GROUP BY c.id, c.nom, c.description ORDER BY c.nom'
)->fetchAll();

$titrePage = 'Catégories';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/menu_admin.php';
?>
<section class="tableau">
    <h1>Gestion des catégories</h1>
    <?php if ($erreur): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>

    <form method="post" action="categories.php" class="filtres ajout">
        <input type="hidden" name="id" value="<?= (int) $edition['id'] ?>">
        <input name="nom" placeholder="Nom" aria-label="Nom" maxlength="80" value="<?= htmlspecialchars($edition['nom']) ?>" required>
        <input name="description" placeholder="Description" aria-label="Description" value="<?= htmlspecialchars((string) $edition['description']) ?>">
        <button class="bouton"><?= $edition['id'] ? 'Enregistrer' : 'Ajouter' ?></button>
    </form>

    <div class="defile">
        <table class="table">
            <tr><th>Nom</th><th>Description</th><th>Livres</th><th>Actions</th></tr>
            <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['nom']) ?></td>
                <td><?= htmlspecialchars((string) $c['description']) ?></td>
                <td><?= (int) $c['total'] ?></td>
                <td class="actions">
                    <a class="modifier" href="categories.php?modifier=<?= (int) $c['id'] ?>">Modifier</a>
                    <form method="post" action="categories.php" onsubmit="return confirm('Supprimer cette catégorie ?')">
                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                        <button class="annuler" name="supprimer">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>