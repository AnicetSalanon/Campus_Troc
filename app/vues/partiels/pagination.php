<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Liens « Précédente 1 2 3 Suivante » ; conserve les autres paramètres de l'adresse.
 *     partiel('pagination', ['page' => $page, 'nb_pages' => $nb_pages, 'route' => 'categorie', 'params' => ['id' => 3]]);
 */
$params = $params ?? [];
$lien = function (int $numero) use ($route, $params): string {
    return url($route, $params + ['page' => $numero]);
};
?>
<?php if ($nb_pages > 1): ?>
    <nav class="pagination" aria-label="Pages">
        <?php if ($page > 1): ?>
            <a href="<?= e($lien($page - 1)) ?>">‹ Précédente</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $nb_pages; $i++): ?>
            <?php if ($i === $page): ?>
                <span class="page-courante" aria-current="page"><?= $i ?></span>
            <?php else: ?>
                <a href="<?= e($lien($i)) ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $nb_pages): ?>
            <a href="<?= e($lien($page + 1)) ?>">Suivante ›</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
