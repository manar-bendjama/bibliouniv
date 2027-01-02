<?php
require 'includes/db.php';

// Les 6 derniers livres ajoutés, avec le nom de leur catégorie
$livres = $pdo->query(
    'SELECT l.id, l.titre, l.auteur, l.categorie_id, l.couverture, l.nb_disponibles, c.nom AS categorie
     FROM livres l
     JOIN categories c ON c.id = l.categorie_id
     ORDER BY l.date_ajout DESC, l.id DESC
     LIMIT 4'
)->fetchAll();

// Chiffres affichés sur la page d'accueil
$stats = $pdo->query(
    'SELECT COUNT(*) AS titres, SUM(nb_disponibles) AS disponibles,
            (SELECT COUNT(*) FROM categories) AS categories
     FROM livres'
)->fetch();

$categories = $pdo->query(
    'SELECT c.id, c.nom, COUNT(l.id) AS total
     FROM categories c LEFT JOIN livres l ON l.categorie_id = c.id
     GROUP BY c.id, c.nom ORDER BY c.nom'
)->fetchAll();

$titrePage = 'BiblioUniv, la bibliothèque de la faculté';
require 'includes/header.php';

$vedette = $livres[0] ?? null;          // le tout dernier livre
$autres = array_slice($livres, 1);

// Affiche la couverture d'un livre (image, ou couverture colorée)
function couverture(array $l): string
{
    if ($l['couverture']) {
        return '<img class="couverture" src="assets/uploads/' . htmlspecialchars($l['couverture']) . '" alt="">';
    }
    return '<span class="couverture couleur-' . ($l['categorie_id'] % 5) . '">' . htmlspecialchars($l['titre']) . '</span>';
}
?>
<link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,700;1,600&display=swap" rel="stylesheet">

<section class="a-tete">
    <div class="a-banniere">
        <h1>Bienvenue à BiblioUniv</h1>
        <p class="a-devise">Votre espace de savoir, de recherche et de découverte.</p>
        <form class="a-recherche" action="catalogue.php" method="get">
            <input type="search" name="q" placeholder="Rechercher un livre, un auteur ou un ISBN" aria-label="Rechercher un livre">
            <button class="bouton" type="submit">Rechercher</button>
        </form>
         <div class="rapide">
    <span>Accès rapide :</span>
    <?php foreach (array_slice($categories, 0, 4) as $cat): ?>
        <a href="catalogue.php?categorie=<?= (int) $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></a>
    <?php endforeach; ?>
</div>
    </div>
</section>

<section class="a-categories">
    <h2>Explorez nos catégories</h2>
    <?php
    $icones = ['M4 5h16v11H4zM2 20h20', 'M17 5H7l6 7-6 7h10', 'M9 3h6M10 3v6l-5 10h14L14 9V3',
               'M3 17l6-6 4 4 8-8M15 7h6v6', 'M3 5c3-1 6-1 9 1 3-2 6-2 9-1v13c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v13'];
    ?>
    <ul>
        <?php foreach ($categories as $cat): ?>
        <li><a href="catalogue.php?categorie=<?= (int) $cat['id'] ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $icones[($cat['id'] - 1) % 5] ?>"/></svg>
            <strong><?= htmlspecialchars($cat['nom']) ?></strong>
            <span>Découvrir (<?= (int) $cat['total'] ?>)</span>
        </a></li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="a-livres">
    <h2>Nos derniers livres</h2>
    <ul>
        <?php foreach ($livres as $l): ?>
        <li>
            <div class="a-image"><?= couverture($l) ?></div>
            <div class="a-infos">
                <small><?= htmlspecialchars($l['categorie']) ?></small>
                <h3><?= htmlspecialchars($l['titre']) ?></h3>
                <p><?= htmlspecialchars($l['auteur']) ?></p>
                <a href="livre.php?id=<?= (int) $l['id'] ?>">Voir les détails &#8594;</a>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="a-etapes">
    <h2>Comment emprunter ?</h2>
    <ol>
        <li><b>1</b><h3>Réservez</h3><p>Choisissez un livre disponible. Trois réservations ou emprunts au maximum.</p></li>
        <li><b>2</b><h3>Attendez la validation</h3><p>Tant que la réservation est en attente, vous pouvez l’annuler.</p></li>
        <li><b>3</b><h3>Lisez, puis rendez</h3><p>Le prêt dure 14 jours. Un retard bloque les nouvelles réservations.</p></li>
    </ol>
</section>

<?php require 'includes/footer.php'; ?>
