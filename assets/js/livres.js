document.querySelectorAll('.supprimer').forEach(function (bouton) {
    bouton.addEventListener('click', async function () {
        if (!confirm('Supprimer définitivement ce livre ?')) return;
        const reponse = document.getElementById('reponse');

        try {
            const r = await fetch('../ajax/supprimer_livre.php', {
                method: 'POST',
                body: new URLSearchParams({ id: bouton.dataset.id })
            });
            const data = await r.json();
            reponse.textContent = data.message;
            reponse.className = data.ok ? 'succes' : 'erreur';
            if (data.ok) bouton.closest('tr').remove();   // la ligne disparaît sans recharger
            reponse.scrollIntoView({ block: 'center' });
        } catch (e) {
            reponse.textContent = 'La suppression a échoué.';
            reponse.className = 'erreur';
        }
    });
});