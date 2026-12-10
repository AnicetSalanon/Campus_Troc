<?php
// Fait par : David (pages publiques)
/*
 * Vue : recherche.  Variables : $categories, $valeurs, $erreurs,
 * $annonces (null = aucune recherche lancée) et, après une recherche : $nb_resultats, $page, $nb_pages
 */
?>
<section class="bandeau">
    <h1>Rechercher une annonce</h1>
    <?php partiel('formulaire_recherche_David', ['categories' => $categories, 'valeurs' => $valeurs]); ?>
</section>

<section class="section">
    <?php partiel('erreurs', ['erreurs' => $erreurs]); ?>
    <?php if ($annonces !== null): ?>
        <h2><?= $nb_resultats ?> résultat<?= $nb_resultats > 1 ? 's' : '' ?>
            <?= $valeurs['mot'] !== '' ? 'pour « ' . e($valeurs['mot']) . ' »' : '' ?></h2>
        <?php partiel('grille_annonces_David', ['annonces' => $annonces, 'message_vide' => 'Aucune annonce ne correspond à votre recherche.']); ?>
        <?php partiel('pagination', [
            'page' => $page, 'nb_pages' => $nb_pages, 'route' => 'recherche',
            'params' => ['mot' => $valeurs['mot'], 'prix_max' => $valeurs['prix_max'], 'categorie' => $valeurs['categorie']],
        ]); ?>
    <?php endif; ?>
</section>
