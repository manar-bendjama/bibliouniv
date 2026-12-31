<?php
require __DIR__ . '/../includes/garde.php';
exigerRole('admin');
require __DIR__ . '/../includes/db.php';

$dossier = __DIR__ . '/../assets/uploads/';
$vide = ['id' => 0, 'titre' => '', 'auteur' => '', 'editeur' => '', 'annee' => '', 'isbn' => '',
         'resume' => '', 'couverture' => null, 'nb_exemplaires' => 1, 'categorie_id' => ''];
$livre = $vide;
$erreur = '';

function chercherLivre(PDO $pdo, int $id)
{
    $req = $pdo->prepare('SELECT * FROM livres WHERE id = ?');
    $req->execute([$id]);
    return $req->fetch();
}

if (isset($_GET['modifier'])) $livre = chercherLivre($pdo, (int) $_GET['modifier']) ?: $vide;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $ancien = $id ? chercherLivre($pdo, $id) : false;
    $livre = array_merge($vide, $ancien ?: []);
    foreach (['titre', 'auteur', 'editeur', 'annee', 'isbn', 'resume', 'nb_exemplaires', 'categorie_id'] as $c) {
        $livre[$c] = trim($_POST[$c] ?? '');
    }

    // Exemplaires actuellement prêtés : ils ne sont pas disponibles
    $req = $pdo->prepare('SELECT COUNT(*) FROM emprunts WHERE livre_id = ? AND date_retour_effective IS NULL');
    $req->execute([$id]);
    $pretes = (int) $req->fetchColumn();
    $exemplaires = (int) $livre['nb_exemplaires'];

    if ($livre['titre'] === '' || $livre['auteur'] === '' || !$livre['categorie_id']) {
        $erreur = 'Le titre, l’auteur et la catégorie sont obligatoires.';
    } elseif ($exemplaires < max(1, $pretes)) {
        $erreur = 'Nombre d’exemplaires trop petit (prêtés : ' . $pretes . ').';
    }

    // Upload de la couverture : JPG ou PNG, 2 Mo maximum
    $image = $livre['couverture'];
    $fichier = $_FILES['couverture'] ?? null;
    if (!$erreur && $fichier && $fichier['error'] !== UPLOAD_ERR_NO_FILE) {
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        if ($fichier['error'] !== UPLOAD_ERR_OK || $fichier['size'] > 2 * 1024 * 1024) {
            $erreur = 'Image trop lourde (2 Mo maximum) ou envoi interrompu.';
        } else {
            $type = mime_content_type($fichier['tmp_name']);   // vrai type du fichier
            if (!isset($types[$type])) {
                $erreur = 'Format refusé : JPG ou PNG seulement.';
            } else {
                $image = uniqid('livre_') . '.' . $types[$type];
                if (!move_uploaded_file($fichier['tmp_name'], $dossier . $image)) {
                    $erreur = 'Impossible d’enregistrer l’image.';
                }
            }
        }
    }

    if (!$erreur) {
        $valeurs = [$livre['titre'], $livre['auteur'], $livre['editeur'], $livre['annee'] ?: null,
                    $livre['isbn'] ?: null, $livre['resume'], $image, $exemplaires,
                    $exemplaires - $pretes, (int) $livre['categorie_id']];
        try {
            if ($id) {
                $valeurs[] = $id;
                $pdo->prepare('UPDATE livres SET titre=?, auteur=?, editeur=?, annee=?, isbn=?, resume=?,
                    couverture=?, nb_exemplaires=?, nb_disponibles=?, categorie_id=? WHERE id=?')->execute($valeurs);
            } else {
                $pdo->prepare('INSERT INTO livres (titre, auteur, editeur, annee, isbn, resume, couverture,
                    nb_exemplaires, nb_disponibles, categorie_id) VALUES (?,?,?,?,?,?,?,?,?,?)')->execute($valeurs);
            }
            // L'ancienne image ne sert plus
            if ($ancien && $ancien['couverture'] && $ancien['couverture'] !== $image) {
                @unlink($dossier . $ancien['couverture']);
            }
            header('Location: livres.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            $erreur = 'Cet ISBN existe déjà.';
        }
    }
}

$categories = $pdo->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();
$livres = $pdo->query(
    'SELECT l.id, l.titre, l.auteur, l.nb_exemplaires, l.nb_disponibles, c.nom AS categorie
     FROM livres l JOIN categories c ON c.id = l.categorie_id ORDER BY l.titre'
)->fetchAll();

$titrePage = 'Livres';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/menu_admin.php';
?>
<section class="tableau">
    <h1>Gestion des livres</h1>
    <?php if ($erreur): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>

    <form method="post" action="livres.php" enctype="multipart/form-data" class="grille">
        <input type="hidden" name="id" value="<?= (int) $livre['id'] ?>">
        <?php foreach (['titre' => 'Titre', 'auteur' => 'Auteur', 'editeur' => 'Éditeur', 'annee' => 'Année', 'isbn' => 'ISBN'] as $c => $libelle): ?>
            <label><?= $libelle ?>
                <input name="<?= $c ?>" type="<?= $c === 'annee' ? 'number' : 'text' ?>" value="<?= htmlspecialchars((string) $livre[$c]) ?>">
            </label>
        <?php endforeach; ?>
        <label>Catégorie
            <select name="categorie_id" required>
                <option value="">Choisir</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= $c['id'] == $livre['categorie_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Exemplaires <input name="nb_exemplaires" type="number" min="1" value="<?= (int) $livre['nb_exemplaires'] ?>" required></label>
        <label>Couverture (JPG/PNG, 2 Mo) <input name="couverture" type="file" accept="image/jpeg,image/png"></label>
        <label class="large">Résumé <textarea name="resume" rows="3"><?= htmlspecialchars((string) $livre['resume']) ?></textarea></label>
        <button class="bouton"><?= $livre['id'] ? 'Enregistrer les modifications' : 'Ajouter le livre' ?></button>
    </form>

    <p id="reponse" aria-live="polite"></p>
    <div class="defile">
        <table class="table">
            <tr><th>Titre</th><th>Auteur</th><th>Catégorie</th><th>Disponibles</th><th>Actions</th></tr>
            <?php foreach ($livres as $l): ?>
            <tr>
                <td><?= htmlspecialchars($l['titre']) ?></td>
                <td><?= htmlspecialchars($l['auteur']) ?></td>
                <td><?= htmlspecialchars($l['categorie']) ?></td>
                <td><?= (int) $l['nb_disponibles'] ?> / <?= (int) $l['nb_exemplaires'] ?></td>
                <td class="actions">
                    <a class="modifier" href="livres.php?modifier=<?= (int) $l['id'] ?>">Modifier</a>
                    <button class="annuler supprimer" data-id="<?= (int) $l['id'] ?>">Supprimer</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<script src="<?= $base ?>assets/js/livres.js"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>