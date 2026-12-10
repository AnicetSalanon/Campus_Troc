<?php
// Fait par : Anicet (compte et droits)
/* Vue : inscription.  Variables : $valeurs, $erreurs */
?>
<h1>Créer un compte</h1>

<form class="formulaire" method="post" action="<?= e(url('inscription')) ?>" novalidate>
    <?= Csrf::champ() ?>
    <?php partiel('erreurs', ['erreurs' => $erreurs]); ?>

    <div class="champ">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" maxlength="50" required value="<?= e($valeurs['nom']) ?>">
    </div>
    <div class="champ">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" maxlength="50" required value="<?= e($valeurs['prenom']) ?>">
    </div>
    <div class="champ">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="255" required value="<?= e($valeurs['email']) ?>">
    </div>
    <div class="champ">
        <label for="telephone">Téléphone <span class="aide">(facultatif)</span></label>
        <input type="tel" id="telephone" name="telephone" maxlength="20" value="<?= e($valeurs['telephone']) ?>">
    </div>
    <div class="champ">
        <label for="mot_de_passe">Mot de passe <span class="aide">(8 caractères minimum)</span></label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8">
    </div>
    <div class="champ">
        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" required minlength="8">
    </div>

    <button type="submit">Créer mon compte</button>
    <p class="aide">Déjà inscrit ? <a href="<?= e(url('connexion')) ?>">Se connecter</a></p>
</form>
