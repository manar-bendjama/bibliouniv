const formulaire = document.getElementById('contact');

formulaire.addEventListener('submit', async function (event) {
    event.preventDefault();                       // pas de rechargement de la page
    const reponse = document.getElementById('reponse');

    // Validation côté client
    if (!formulaire.checkValidity()) {
        formulaire.reportValidity();
        return;
    }

    try {
        const r = await fetch('ajax/envoyer.php', { method: 'POST', body: new FormData(formulaire) });
        const data = await r.json();
        reponse.textContent = data.message;
        reponse.className = data.ok ? 'succes' : 'erreur';
        if (data.ok) formulaire.reset();
    } catch (e) {
        reponse.textContent = 'L’envoi a échoué. Réessayez.';
        reponse.className = 'erreur';
    }
});