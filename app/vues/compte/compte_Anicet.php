<?php
// Fait par : Anicet (compte et droits)
/*
 * Vue : mon compte.  Variables : $valeurs, $erreurs (['infos' => [], 'mot_de_passe' => [], 'supprimer' => []])
 * Trois formulaires distingués par le champ caché « action ».
 */
$action = e(url('compte'));
?>
<h1>Mon compte</h1>

<div class="colonnes">
    <form class="formulaire" method="post" action="<?= $action ?>" novalidate>
        <?= Csrf::champ() ?>
        <h2>Mes informations</h2>
        <input type="hidden" name="action" value="infos">
        <?php partiel('erreurs', ['erreurs' => $erreurs['infos']]); ?>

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
        <button type="submit">Enregistrer</button>
    </form>

    <div>
        <form class="formulaire" method="post" action="<?= $action ?>" novalidate>
            <?= Csrf::champ() ?>
            <h2>Changer mon mot de passe</h2>
            <input type="hidden" name="action" value="mot_de_passe">
            <?php partiel('erreurs', ['erreurs' => $erreurs['mot_de_passe']]); ?>

            <div class="champ">
                <label for="ancien">Mot de passe actuel</label>
                <input type="password" id="ancien" name="ancien" required>
            </div>
            <div class="champ">
                <label for="nouveau">Nouveau mot de passe <span class="aide">(8 caractères minimum)</span></label>
                <input type="password" id="nouveau" name="nouveau" required minlength="8">
            </div>
            <div class="champ">
                <label for="confirmation_mdp">Confirmer le nouveau mot de passe</label>
                <input type="password" id="confirmation_mdp" name="confirmation" required minlength="8">
            </div>
            <button type="submit">Changer le mot de passe</button>
        </form>

        <form class="formulaire zone-danger" method="post" action="<?= $action ?>" novalidate
              data-confirmation="Supprimer définitivement votre compte, vos annonces et vos messages ?">
            <?= Csrf::champ() ?>
            <h2>Supprimer mon compte</h2>
            <input type="hidden" name="action" value="supprimer">
            <?php partiel('erreurs', ['erreurs' => $erreurs['supprimer']]); ?>
            <p>Vos annonces, vos favoris et vos messages seront définitivement supprimés.</p>
            <div class="champ">
                <label for="mdp_suppression">Mot de passe pour confirmer</label>
                <input type="password" id="mdp_suppression" name="mot_de_passe" required>
            </div>
            <button type="submit" class="bouton-danger">Supprimer mon compte</button>
        </form>
    </div>
</div>
