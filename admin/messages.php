<?php
require __DIR__ . '/../includes/garde.php';
exigerRole('admin');
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare('UPDATE messages SET lu = 1 WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
    header('Location: messages.php');
    exit;
}

$messages = $pdo->query('SELECT * FROM messages ORDER BY lu, date_envoi DESC')->fetchAll();

$titrePage = 'Messages';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/menu_admin.php';
?>
<section class="tableau">
    <h1>Messages reçus</h1>
    <?php if (!$messages): ?><p>Aucun message pour le moment.</p><?php endif; ?>
    <ul class="prets">
        <?php foreach ($messages as $m): ?>
        <li class="<?= $m['lu'] ? '' : 'nonlu' ?>">
            <div>
                <strong><?= htmlspecialchars($m['sujet']) ?></strong>
                <span><?= htmlspecialchars($m['nom'] . ' (' . $m['email'] . ')') ?>, le <?= date('d/m/Y H:i', strtotime($m['date_envoi'])) ?></span>
                <p><?= nl2br(htmlspecialchars($m['message'])) ?></p>
            </div>
            <?php if (!$m['lu']): ?>
            <form method="post">
                <button class="modifier" name="id" value="<?= (int) $m['id'] ?>">Marquer comme lu</button>
            </form>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>