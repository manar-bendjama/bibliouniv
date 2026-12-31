<?php
require 'includes/db.php';

$req = $pdo->prepare(
    'SELECT l.*, c.nom AS categorie FROM livres l
     JOIN categories c ON c.id = l.categorie_id WHERE l.id = ?'
);
$req->execute([(int) ($_GET['id'] ?? 0)]);
$livre = $req->fetch();

$titrePage = $livre ? $livre['titre'] : 'Livre introuvable';
require 'includes/header.php';
?>
<section class="fiche">
<?php if (!$livre): ?>
    <h1>Livre introuvable</h1>
    <p><a class="bouton" href="catalogue.php">Retour au catalogue</a></p>
<?php else: ?>
    <div class="cadre">
        <?php if ($livre['couverture']): ?>
            <img class="couverture" src="assets/uploads/<?= htmlspecialchars($livre['couverture']) ?>" alt="Couverture">
        <?php else: ?>
            <span class="couverture couleur-<?= $livre['categorie_id'] % 5 ?>"><?= htmlspecialchars($livre['titre']) ?></span>
        <?php endif; ?>
    </div>
    <div>
        <h1><?= htmlspecialchars($livre['titre']) ?></h1>
        <dl>
            <?php foreach (['Auteur' => 'auteur', 'Éditeur' => 'editeur', 'Année' => 'annee', 'ISBN' => 'isbn', 'Catégorie' => 'categorie'] as $libelle => $cle): ?>
                <dt><?= $libelle ?></dt><dd><?= htmlspecialchars((string) $livre[$cle]) ?></dd>
            <?php endforeach; ?>
            <dt>Exemplaires disponibles</dt><dd><?= (int) $livre['nb_disponibles'] ?> sur <?= (int) $livre['nb_exemplaires'] ?></dd>
        </dl>
        <p><?= nl2br(htmlspecialchars((string) $livre['resume'])) ?></p>

        <?php if ($role === 'etudiant' && $livre['nb_disponibles'] > 0): ?>
            <button class="bouton" id="reserver" data-id="<?= (int) $livre['id'] ?>">Réserver ce livre</button>
        <?php elseif (!$role): ?>
            <a class="bouton" href="auth/login.php">Connectez-vous pour réserver</a>
        <?php elseif ($livre['nb_disponibles'] == 0): ?>
            <p class="erreur">Aucun exemplaire disponible pour le moment.</p>
        <?php endif; ?>
        <p id="reponse" aria-live="polite"></p>
    </div>
<?php endif; ?>
</section>
<script src="assets/js/reservation.js"></script>
<?php require 'includes/footer.php'; ?>