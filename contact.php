<?php
$titrePage = 'Contact';
require 'includes/header.php';
?>
<section class="formulaire">
    <h1>Contactez la bibliothèque</h1>
    <form id="contact" novalidate>
        <label for="nom">Nom</label>
        <input id="nom" name="nom" maxlength="100" required>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" maxlength="100" required>
        <label for="sujet">Sujet</label>
        <input id="sujet" name="sujet" maxlength="150" required>
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6" maxlength="2000" required></textarea>
        <button class="bouton" type="submit">Envoyer le message</button>
    </form>
    <p id="reponse" aria-live="polite"></p>
</section>
<script src="assets/js/contact.js"></script>
<?php require 'includes/footer.php'; ?>