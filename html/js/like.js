document.querySelectorAll("button.btn-like").forEach(function (bouton) {
    bouton.addEventListener("click", function (evenement) {
        evenement.preventDefault();
        const compteur = bouton.querySelector(".nb-likes");
        const like = !bouton.classList.contains("actif");
        bouton.classList.toggle("actif", like);
        bouton.querySelector("i").className = like ? "bi bi-heart-fill" : "bi bi-heart";
        compteur.textContent = parseInt(compteur.textContent, 10) + (like ? 1 : -1);
    });
});
