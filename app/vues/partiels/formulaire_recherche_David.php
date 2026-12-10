<?php
// Fait par : David (pages publiques)
/*
 * Formulaire de recherche (bandeau de l'accueil et page Recherche), en GET vers index.php.
 * Variables : $categories, $valeurs (facultatif : mot, prix_max, categorie)
 */
$valeurs = $valeurs ?? [];
$id_categorie = (int) ($valeurs['categorie'] ?? 0);
?>
<form class="recherche-ligne" method="get" action="<?= e(BASE_URL . 'index.php') ?>">
    <input type="hidden" name="route" value="recherche">
    <div class="champ champ-mot">
        <label for="mot">Mot recherché</label>
        <input type="search" id="mot" name="mot" placeholder="Ex. : bureau, calculatrice..." value="<?= e($valeurs['mot'] ?? '') ?>">
    </div>
    <div class="champ champ-prix">
        <label for="prix_max">Prix maximum (€)</label>
        <input type="number" id="prix_max" name="prix_max" min="0" step="1" placeholder="50" value="<?= e($valeurs['prix_max'] ?? '') ?>">
    </div>
    <div class="champ champ-categorie">
        <label for="categorie">Catégorie</label>
        <select id="categorie" name="categorie">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id_categorie'] ?>"
                    <?= (int) $categorie['id_categorie'] === $id_categorie ? 'selected' : '' ?>>
                    <?= e($categorie['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="bouton-orange">Rechercher</button>
</form>
