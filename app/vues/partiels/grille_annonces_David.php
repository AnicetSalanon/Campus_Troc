<?php
// Fait par : David (pages publiques)
/* Grille de cartes, ou un message si la liste est vide.  Variables : $annonces, $message_vide */
?>
<?php if (empty($annonces)): ?>
    <p class="vide"><?= e($message_vide) ?></p>
<?php else: ?>
    <div class="grille-annonces">
        <?php foreach ($annonces as $annonce): ?>
            <?php partiel('carte_annonce_David', ['annonce' => $annonce]); ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
