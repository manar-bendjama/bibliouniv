const bouton = document.getElementById('reserver');

if (bouton) {
    bouton.addEventListener('click', async function () {
        const reponse = document.getElementById('reponse');
        bouton.disabled = true;                     // évite le double clic

        try {
            const r = await fetch('ajax/reserver.php', {
                method: 'POST',
                body: new URLSearchParams({ livre_id: bouton.dataset.id })
            });
            const data = await r.json();
            reponse.textContent = data.message;
            reponse.className = data.ok ? 'succes' : 'erreur';
            bouton.disabled = data.ok;
        } catch (e) {
            reponse.textContent = 'La demande a échoué. Réessayez.';
            reponse.className = 'erreur';
            bouton.disabled = false;
        }
    });
}