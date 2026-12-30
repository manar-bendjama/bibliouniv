// Vérification AJAX quand on quitte le champ
['email', 'matricule'].forEach(function (champ) {
    const input = document.getElementById(champ);
    const message = document.getElementById('msg-' + champ);

    input.addEventListener('blur', async function () {
        const valeur = input.value.trim();
        if (!valeur) { message.textContent = ''; return; }

        const reponse = await fetch('../ajax/verifier.php?champ=' + champ + '&valeur=' + encodeURIComponent(valeur));
        const data = await reponse.json();

        message.textContent = data.pris ? 'Déjà utilisé.' : 'Disponible.';
        message.className = data.pris ? 'erreur' : 'succes';
    });
});

// Validation côté client : les deux mots de passe doivent être identiques
document.getElementById('inscription').addEventListener('submit', function (event) {
    const mdp = document.getElementById('mot_de_passe').value;
    const confirmation = document.getElementById('confirmation').value;
    const message = document.getElementById('msg-confirmation');

    if (mdp !== confirmation) {
        event.preventDefault();   // on bloque l'envoi
        message.textContent = 'Les deux mots de passe sont différents.';
        message.className = 'erreur';
    }
});
