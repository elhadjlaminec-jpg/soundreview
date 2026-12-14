const formulaireFiltres = document.getElementById('filtres');

if (formulaireFiltres) {
    const listeCritiques = document.getElementById('liste-critiques');
    const choixCategorie = document.getElementById('filtre-categorie');
    const choixNote = document.getElementById('filtre-note');
    const recherche = document.getElementById('filtre-recherche');
    const aucunResultat = document.getElementById('aucun-resultat');
    const puces = document.querySelectorAll('.sr-chip[data-categorie]');

    function filtrer() {
        const categorie = choixCategorie.value;
        const noteMin = parseInt(choixNote.value, 10);
        const texte = recherche.value.trim().toLowerCase();
        let nbVisibles = 0;

        document.querySelectorAll('.carte-critique').forEach(function (carte) {
            const categories = carte.dataset.categories.split(',');
            const bonneCategorie = categorie === '0' || categories.includes(categorie);
            const bonneNote = parseInt(carte.dataset.note, 10) >= noteMin;
            const bonTexte = carte.dataset.recherche.includes(texte);
            const visible = bonneCategorie && bonneNote && bonTexte;

            carte.classList.toggle('d-none', !visible);
            if (visible) {
                nbVisibles++;
            }
        });

        aucunResultat.classList.toggle('d-none', nbVisibles > 0);

        puces.forEach(function (puce) {
            puce.classList.toggle('active', puce.dataset.categorie === categorie);
        });
    }

    if (listeCritiques.dataset.complet === '1') {
        choixCategorie.addEventListener('change', filtrer);
        choixNote.addEventListener('change', filtrer);
        recherche.addEventListener('input', filtrer);

        formulaireFiltres.addEventListener('submit', function (evenement) {
            evenement.preventDefault();
            filtrer();
        });

        puces.forEach(function (puce) {
            puce.addEventListener('click', function (evenement) {
                evenement.preventDefault();
                choixCategorie.value = puce.dataset.categorie;
                filtrer();
            });
        });
    }
}
