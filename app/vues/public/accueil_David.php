<?php
// Fait par : David (pages publiques)
/* Vue : accueil.  Variables : $categories, $annonces, $page, $nb_pages */
?>
<section class="bandeau">
    <h1>Vendez, donnez, échangez entre étudiants</h1>
    <?php partiel('formulaire_recherche_David', ['categories' => $categories]); ?>
</section>

<section class="section">
    <h2>Catégories</h2>
    <?php partiel('pastilles_categories_David', ['categories' => $categories]); ?>
</section>

<section class="section">
    <h2>Dernières annonces<?= $page > 1 ? ' – page ' . $page : '' ?></h2>
    <?php partiel('grille_annonces_David', ['annonces' => $annonces, 'message_vide' => 'Aucune annonce en ligne pour le moment.']); ?>
    <?php partiel('pagination', ['page' => $page, 'nb_pages' => $nb_pages, 'route' => 'accueil']); ?>
</section>
