/* Fait par : Tout le groupe (fichier commun) */
/*
 * Campus Troc – petits scripts de confort.
 * Le site fonctionne sans JavaScript : toutes les règles sont contrôlées en PHP.
 */

// 1. Demande de confirmation avant une action définitive
//    (formulaire avec l'attribut data-confirmation="Texte de la question")
document.querySelectorAll('form[data-confirmation]').forEach(function (formulaire) {
    formulaire.addEventListener('submit', function (evenement) {
        if (!window.confirm(formulaire.dataset.confirmation)) {
            evenement.preventDefault();
        }
    });
});

// 2. Formulaire d'annonce : le champ « État » est masqué pour un logement ou un service
//    (options de catégorie marquées data-sans-etat)
(function () {
    var categorie = document.getElementById('id_categorie');
    var etat = document.getElementById('etat');
    var champEtat = document.getElementById('champ-etat');
    if (!categorie || !etat || !champEtat) {
        return;
    }

    var optionSansObjet = etat.querySelector('option[value=""]');

    function mettreAJour() {
        var option = categorie.options[categorie.selectedIndex];
        var sansEtat = option && option.dataset.sansEtat === '1';

        champEtat.hidden = sansEtat;
        if (sansEtat) {
            etat.value = '';
        }
        // Pour un objet, « Sans objet » n'a pas de sens : on le cache de la liste
        if (optionSansObjet) {
            optionSansObjet.hidden = !sansEtat && categorie.value !== '';
        }
    }

    categorie.addEventListener('change', mettreAJour);
    mettreAJour();
})();
