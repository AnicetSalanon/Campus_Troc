<?php
// Fait par : Anicet (compte et droits)
/* Vue : connexion.  Variables : $email, $erreurs */
?>
<h1>Connexion</h1>

<form class="formulaire" method="post" action="<?= e(url('connexion')) ?>" novalidate>
    <?= Csrf::champ() ?>
    <?php partiel('erreurs', ['erreurs' => $erreurs]); ?>

    <div class="champ">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?= e($email) ?>">
    </div>
    <div class="champ">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    </div>

    <button type="submit">Se connecter</button>
    <p class="aide">Pas encore de compte ? <a href="<?= e(url('inscription')) ?>">Créer un compte</a></p>
</form>
