// Catalogue écrit avec React (sans JSX : h() crée un élément)
const h = React.createElement;
const { useState, useEffect } = React;
const racine = document.getElementById('catalogue');
const depart = JSON.parse(racine.dataset.depart);

// Une carte de livre
function Carte({ livre }) {
    const dispo = Number(livre.nb_disponibles) > 0;
    const couverture = livre.couverture
        ? h('img', { className: 'couverture', src: 'assets/uploads/' + livre.couverture, alt: '' })
        : h('span', { className: 'couverture couleur-' + (livre.categorie_id % 5) }, livre.titre);

    return h('li', null,
        h('div', { className: 'cadre' }, couverture),
        h('div', { className: 'infos' },
            h('p', { className: 'etiquettes' },
                h('span', null, livre.categorie),
                h('span', { className: dispo ? 'oui' : 'non' }, dispo ? 'Disponible' : 'Indisponible')),
            h('h3', null, livre.titre),
            h('p', null, livre.auteur),
            h('a', { className: 'bouton', href: 'livre.php?id=' + livre.id }, 'Voir les détails')));
}

function Catalogue() {
    const [filtres, setFiltres] = useState({ q: depart.q, categorie: depart.categorie, dispo: '', page: 1 });
    const [resultat, setResultat] = useState(null);
    const [erreur, setErreur] = useState(false);

    // Relancé à chaque changement des filtres
    useEffect(() => {
        const controle = new AbortController();
        const attente = setTimeout(() => {          // attend la fin de la saisie
            fetch('ajax/recherche.php?' + new URLSearchParams(filtres), { signal: controle.signal })
                .then(r => r.json())
                .then(data => { setResultat(data); setErreur(false); })
                .catch(e => { if (e.name !== 'AbortError') setErreur(true); });
        }, 300);
        return () => { clearTimeout(attente); controle.abort(); };
    }, [filtres]);

    // Modifier un filtre ramène à la page 1
    const changer = (nom, valeur) => setFiltres({ ...filtres, page: 1, [nom]: valeur });

    return h(React.Fragment, null,
        h('div', { className: 'filtres' },
            h('input', { type: 'search', placeholder: 'Titre, auteur ou ISBN', 'aria-label': 'Rechercher',
                value: filtres.q, onChange: e => changer('q', e.target.value) }),
            h('select', { 'aria-label': 'Catégorie', value: filtres.categorie, onChange: e => changer('categorie', e.target.value) },
                h('option', { value: '' }, 'Toutes les catégories'),
                depart.categories.map(c => h('option', { key: c.id, value: c.id }, c.nom))),
            h('select', { 'aria-label': 'Disponibilité', value: filtres.dispo, onChange: e => changer('dispo', e.target.value) },
                h('option', { value: '' }, 'Toutes les disponibilités'),
                h('option', { value: '1' }, 'Disponible'),
                h('option', { value: '0' }, 'Indisponible'))),

        erreur && h('p', { className: 'erreur' }, 'La recherche a échoué. Vérifiez que MySQL est démarré.'),
        resultat && h('p', null, resultat.total === 0 ? 'Aucun livre ne correspond à votre recherche.' : resultat.total + ' livre(s) trouvé(s)'),
        resultat && h('ul', { className: 'livres' }, resultat.livres.map(l => h(Carte, { key: l.id, livre: l }))),

        resultat && resultat.pages > 1 && h('div', { className: 'pagination' },
            Array.from({ length: resultat.pages }, (_, i) => h('button', {
                key: i,
                className: resultat.page === i + 1 ? 'actif' : '',
                onClick: () => setFiltres({ ...filtres, page: i + 1 })
            }, i + 1))));
}

ReactDOM.createRoot(racine).render(h(Catalogue));