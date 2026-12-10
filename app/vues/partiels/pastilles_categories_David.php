<?php
// Fait par : David (pages publiques)
/* Pastilles des catégories.  Variables : $categories, $id_actif (catégorie affichée, facultatif) */
$id_actif = $id_actif ?? null;
?>
<ul class="pastilles">
    <?php foreach ($categories as $categorie): ?>
        <li><a class="<?= (int) $categorie['id_categorie'] === $id_actif ? 'pastille active' : 'pastille' ?>"
               href="<?= e(url('categorie', ['id' => (int) $categorie['id_categorie']])) ?>"><?= e($categorie['nom']) ?></a></li>
    <?php endforeach; ?>
</ul>
