<?php
// Fait par : Tout le groupe (fichier commun)
/* Liste des erreurs d'un formulaire refusé.  partiel('erreurs', ['erreurs' => $erreurs]); */
?>
<?php if (!empty($erreurs)): ?>
    <ul class="erreurs">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
