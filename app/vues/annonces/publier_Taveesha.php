<?php
// Fait par : Taveesha (annonces)
/* Vue : publier une annonce.  Variables : $valeurs, $erreurs, $categories */
?>
<h1>Publier une annonce</h1>
<?php partiel('formulaire_annonce_Taveesha', [
    'valeurs' => $valeurs, 'erreurs' => $erreurs, 'categories' => $categories,
    'action'  => url('publier'), 'bouton' => 'Publier l\'annonce', 'avec_photos' => true,
]); ?>
