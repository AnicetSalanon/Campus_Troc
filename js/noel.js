/* Fait par : Tout le groupe (fichier commun) */
/*
 * Campus Troc – neige du décor de Noël (chargé seulement si DECOR_NOEL vaut true dans config.php).
 * Quelques flocons décoratifs, ignorés par les lecteurs d'écran, et aucun si l'utilisateur
 * a demandé de réduire les animations.
 */
(function () {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    var neige = document.createElement('div');
    neige.className = 'noel-neige';
    neige.setAttribute('aria-hidden', 'true');

    var nombre = window.innerWidth < 700 ? 18 : 35;
    for (var i = 0; i < nombre; i++) {
        var flocon = document.createElement('span');
        flocon.className = 'noel-flocon';
        flocon.textContent = Math.random() < 0.5 ? '❄' : '•';
        flocon.style.left = (Math.random() * 100) + 'vw';
        flocon.style.fontSize = (8 + Math.random() * 14) + 'px';
        flocon.style.opacity = (0.4 + Math.random() * 0.5).toFixed(2);
        flocon.style.animationDuration = (9 + Math.random() * 12) + 's';
        flocon.style.animationDelay = (-Math.random() * 20) + 's';   // déjà en train de tomber au chargement
        neige.appendChild(flocon);
    }
    document.body.appendChild(neige);
})();
