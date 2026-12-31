<div class="sousmenu">
    <?php foreach (['dashboard' => 'Tableau de bord', 'categories' => 'Catégories', 'livres' => 'Livres',
                    'etudiants' => 'Étudiants', 'reservations' => 'Réservations',
                    'emprunts' => 'Emprunts', 'messages' => 'Messages'] as $page => $libelle): ?>
        <a <?= actif("/admin/$page.php") ?> href="<?= $base ?>admin/<?= $page ?>.php"><?= $libelle ?></a>
    <?php endforeach; ?>
</div>