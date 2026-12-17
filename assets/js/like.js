document.querySelectorAll('button.btn-like').forEach(function (bouton) {
    bouton.addEventListener('click', function (evenement) {
        evenement.preventDefault();

        const donnees = new FormData();
        donnees.append('id', bouton.dataset.id);
        donnees.append('csrf', document.querySelector('meta[name="csrf"]').content);

        fetch('/soundreview/api/like.php', { method: 'POST', body: donnees })
            .then(function (reponse) {
                return reponse.json();
            })
            .then(function (resultat) {
                if (resultat.erreur) {
                    alert(resultat.erreur);
                    return;
                }
                bouton.classList.toggle('actif', resultat.like);
                bouton.querySelector('i').className = resultat.like ? 'bi bi-heart-fill' : 'bi bi-heart';
                bouton.querySelector('.nb-likes').textContent = resultat.nb_likes;
            })
            .catch(function () {
                alert('Erreur réseau, réessaie dans un instant.');
            });
    });
});
