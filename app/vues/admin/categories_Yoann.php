<?php
// Fait par : Yoann (administration)
/*
 * Vue : gestion des catégories (ajout, renommage, suppression).
 * Variables : $categories, $nouveau_nom, $erreurs, $erreur_ligne, $noms_saisis
 */
$action = e(url('admin-categories'));
?>
<p class="fil-ariane"><a href="<?= e(url('admin')) ?>">Administration</a> › Catégories</p>
<h1>Catégories</h1>

<form class="formulaire formulaire-ligne" method="post" action="<?= $action ?>" novalidate>
    <?= Csrf::champ() ?>
    <h2>Ajouter une catégorie</h2>
    <input type="hidden" name="action" value="ajouter">
    <?php partiel('erreurs', ['erreurs' => $erreurs]); ?>
    <div class="ligne-formulaire">
        <input type="text" name="nom" maxlength="50" required aria-label="Nom de la catégorie"
               placeholder="Nom de la catégorie" value="<?= e($nouveau_nom) ?>">
        <button type="submit">Ajouter</button>
    </div>
</form>

<section class="section">
    <table class="tableau">
        <thead>
            <tr><th>Nom</th><th>Annonces</th><th>Renommer</th><th>Supprimer</th></tr>
        </thead>
        <tbody>
        <?php foreach ($categories as $categorie): ?>
            <?php $id = (int) $categorie['id_categorie']; ?>
            <tr>
                <td><?= e($categorie['nom']) ?></td>
                <td><?= (int) $categorie['nb_annonces'] ?></td>
                <td>
                    <?php partiel('erreurs', ['erreurs' => $erreur_ligne[$id] ?? []]); ?>
                    <form class="ligne-formulaire" method="post" action="<?= $action ?>">
                        <?= Csrf::champ() ?>
                        <input type="hidden" name="action" value="renommer">
                        <input type="hidden" name="id_categorie" value="<?= $id ?>">
                        <input type="text" name="nom" maxlength="50" required aria-label="Nouveau nom"
                               value="<?= e($noms_saisis[$id] ?? $categorie['nom']) ?>">
                        <button type="submit" class="bouton-secondaire">Renommer</button>
                    </form>
                </td>
                <td>
                    <?php if ((int) $categorie['nb_annonces'] === 0): ?>
                        <form method="post" action="<?= $action ?>"
                              data-confirmation="Supprimer la catégorie « <?= e($categorie['nom']) ?> » ?">
                            <?= Csrf::champ() ?>
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id_categorie" value="<?= $id ?>">
                            <button type="submit" class="bouton-danger">Supprimer</button>
                        </form>
                    <?php else: ?>
                        <span class="aide">Contient des annonces</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
