const toile = document.getElementById('graphe');
const valeurs = JSON.parse(toile.dataset.valeurs);
const total = valeurs.reduce((somme, v) => somme + Number(v.total), 0);

// Écrit le nombre total au centre de l'anneau
const centre = {
    id: 'centre',
    afterDatasetsDraw(chart) {
        const point = chart.getDatasetMeta(0).data[0];
        if (!point) return;
        const ctx = chart.ctx;
        ctx.save();
        ctx.textAlign = 'center';
        ctx.fillStyle = '#3d1c1a';
        ctx.font = "800 38px 'Plus Jakarta Sans', sans-serif";
        ctx.fillText(total, point.x, point.y + 4);
        ctx.font = "14px 'Plus Jakarta Sans', sans-serif";
        ctx.fillText('emprunts', point.x, point.y + 28);
        ctx.restore();
    }
};

new Chart(toile, {
    type: 'doughnut',
    data: {
        labels: valeurs.map(v => v.nom + ' (' + v.total + ')'),
        datasets: [{
            data: valeurs.map(v => Number(v.total)),
            backgroundColor: ['#7d3c37', '#e8b63f', '#2f5f50', '#24466b', '#c9704a'],
            borderColor: '#fff',
            borderWidth: 4,
            borderRadius: 6,
            hoverOffset: 10
        }]
    },
    options: {
        aspectRatio: window.innerWidth < 700 ? 0.9 : 2,   // largeur / hauteur
        cutout: '70%',
        layout: { padding: 8 },
        plugins: {
            legend: {
                position: window.innerWidth < 700 ? 'bottom' : 'right',
                labels: { usePointStyle: true, padding: 18, font: { size: 14 } }
            }
        }
    },
    plugins: [centre]
});