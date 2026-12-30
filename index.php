<?php
require 'includes/db.php';

// Les 6 derniers livres ajoutés, avec le nom de leur catégorie
$livres = $pdo->query(
    'SELECT l.id, l.titre, l.auteur, l.categorie_id, l.couverture, l.nb_disponibles, c.nom AS categorie
     FROM livres l
     JOIN categories c ON c.id = l.categorie_id
     ORDER BY l.date_ajout DESC, l.id DESC
     LIMIT 6'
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
?>

<section class="accueil">
    <div>
        <p class="pastille">Portail académique de la faculté</p>
        <h1>Votre bibliothèque universitaire, accessible partout.</h1>
        <p>Consultez le catalogue, réservez vos ouvrages en ligne et suivez vos emprunts depuis votre espace étudiant.</p>
        <form class="recherche" action="catalogue.php" method="get">
            <input type="search" name="q" placeholder="Titre, auteur ou ISBN" aria-label="Rechercher un livre">
            <button class="bouton" type="submit">Rechercher</button>
        </form>
        <p class="note"><?= (int) $stats['titres'] ?> titres au catalogue, <?= (int) $stats['disponibles'] ?> exemplaires disponibles</p>
    </div>
    <div class="photo" role="img" aria-label="Salle de lecture"></div>
</section>

<section class="disciplines">
    <h2>Nos catégories</h2>
    <ul>
        <?php foreach ($categories as $cat): ?>
        <li><a href="catalogue.php?categorie=<?= (int) $cat['id'] ?>">
            <b class="couleur-<?= $cat['id'] % 5 ?>"><?= htmlspecialchars(mb_substr($cat['nom'], 0, 1)) ?></b>
            <strong><?= htmlspecialchars($cat['nom']) ?></strong>
            <span><?= (int) $cat['total'] ?> titres</span>
        </a></li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="nouveautes">
    <h2>Les derniers livres ajoutés</h2>
    <ul class="livres">
        <?php foreach ($livres as $livre): $dispo = $livre['nb_disponibles'] > 0; ?>
        <li>
            <div class="cadre">
                <?php if ($livre['couverture']): ?>
                    <img class="couverture" src="assets/uploads/<?= htmlspecialchars($livre['couverture']) ?>" alt="">
                <?php else: ?>
                    <span class="couverture couleur-<?= $livre['categorie_id'] % 5 ?>" aria-hidden="true"><?= htmlspecialchars($livre['titre']) ?></span>
                <?php endif; ?>
            </div>
            <div class="infos">
                <p class="etiquettes">
                    <span><?= htmlspecialchars($livre['categorie']) ?></span>
                    <span class="<?= $dispo ? 'oui' : 'non' ?>"><?= $dispo ? 'Disponible' : 'Indisponible' ?></span>
                </p>
                <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                <p><?= htmlspecialchars($livre['auteur']) ?></p>
                <a class="bouton" href="livre.php?id=<?= (int) $livre['id'] ?>">Voir les détails</a>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="parcours">
    <h2>Comment emprunter</h2>
    <ol>
        <li><h3>Réservez</h3><p>Trois réservations ou emprunts en cours au maximum.</p></li>
        <li><h3>Attendez la validation</h3><p>Tant que la réservation est « En attente », vous pouvez l’annuler.</p></li>
        <li><h3>Lisez, puis rendez</h3><p>Le prêt dure 14 jours. Un retard bloque les nouvelles réservations.</p></li>
    </ol>
</section>

<section class="horaires">
    <h2>Horaires</h2>
    <dl>
        <dt>Dimanche à jeudi</dt><dd>de 8 h 30 à 16 h 30</dd>
        <dt>Vendredi et samedi</dt><dd>fermée</dd>
    </dl>
</section>

<?php require 'includes/footer.php'; ?>