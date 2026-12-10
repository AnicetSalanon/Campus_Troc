<?php
// Fait par : Taveesha (annonces)
/* Vue : modifier une annonce (même formulaire, prérempli).  Variables : $annonce, $nb_photos, $valeurs, $erreurs, $categories */
?>
<div class="titre-actions">
    <h1>Modifier « <?= e($annonce['titre']) ?> »</h1>
    <a class="bouton bouton-secondaire" href="<?= e(url('photos-annonce', ['id' => (int) $annonce['id_annonce']])) ?>">
        Gérer les photos (<?= (int) $nb_photos ?>/<?= PHOTOS_MAX ?>)</a>
</div>
<?php partiel('formulaire_annonce_Taveesha', [
    'valeurs' => $valeurs, 'erreurs' => $erreurs, 'categories' => $categories,
    'action'  => url('modifier-annonce', ['id' => (int) $annonce['id_annonce']]),
    'bouton'  => 'Enregistrer les modifications',
]); ?>
