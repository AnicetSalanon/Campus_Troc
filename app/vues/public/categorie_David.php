<?php
// Fait par : David (pages publiques)
/*
 * Vue : catégories.  Variables : $categories, $categorie (null = liste seule)
 * et, si une catégorie est choisie : $nb_annonces, $annonces, $page, $nb_pages
 */
?>
<h1><?= $categorie !== null ? e($categorie['nom']) : 'Catégories' ?></h1>

<?php partiel('pastilles_categories_David', [
    'categories' => $categories,
    'id_actif'   => $categorie !== null ? (int) $categorie['id_categorie'] : null,
]); ?>

<?php if ($categorie !== null): ?>
    <section class="section">
        <h2><?= $nb_annonces ?> annonce<?= $nb_annonces > 1 ? 's' : '' ?> en ligne, de la moins chère à la plus chère</h2>
        <?php partiel('grille_annonces_David', ['annonces' => $annonces, 'message_vide' => 'Aucune annonce en ligne dans cette catégorie.']); ?>
        <?php partiel('pagination', [
            'page' => $page, 'nb_pages' => $nb_pages, 'route' => 'categorie',
            'params' => ['id' => (int) $categorie['id_categorie']],
        ]); ?>
    </section>
<?php else: ?>
    <p class="aide section">Choisissez une catégorie pour voir ses annonces.</p>
<?php endif; ?>
