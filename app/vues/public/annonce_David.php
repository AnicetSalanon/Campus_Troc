<?php
// Fait par : David (pages publiques)
/*
 * Vue : page d'une annonce.  Variables : $annonce, $photos, $auteur, $favori, $lien_connexion, $auth
 * Le téléphone du vendeur n'est affiché qu'aux utilisateurs connectés.
 */
$id = (int) $annonce['id_annonce'];
$don = (float) $annonce['prix'] == 0;
?>
<p class="fil-ariane">
    <a href="<?= e(url('categorie', ['id' => (int) $annonce['id_categorie']])) ?>"><?= e($annonce['nom_categorie']) ?></a>
    › <?= e($annonce['titre']) ?>
</p>

<div class="annonce">
    <div class="annonce-photos">
        <?php if (empty($photos)): ?>
            <img class="photo-grande" src="<?= e(image_annonce(null)) ?>" alt="Pas de photo">
        <?php else: ?>
            <?php foreach ($photos as $i => $photo): ?>
                <img class="<?= $i === 0 ? 'photo-grande' : 'photo-petite' ?>"
                     src="<?= e(image_annonce($photo['chemin'])) ?>"
                     alt="<?= e($annonce['titre']) ?> – photo <?= (int) $photo['ordre'] ?>">
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="annonce-infos">
        <div class="carte-categorie"><?= e($annonce['nom_categorie']) ?></div>
        <h1><?= e($annonce['titre']) ?></h1>
        <p class="prix prix-grand<?= $don ? ' prix-don' : '' ?>"><?= e(format_prix($annonce['prix'])) ?></p>

        <?php if ($annonce['statut'] !== 'en_ligne'): ?>
            <p><span class="statut statut-<?= e($annonce['statut']) ?>"><?= e(libelle_statut($annonce['statut'])) ?></span></p>
        <?php endif; ?>

        <ul class="details">
            <li><strong>Ville :</strong> <?= e($annonce['ville']) ?></li>
            <?php if ($annonce['etat'] !== null): ?>
                <li><strong>État :</strong> <?= e(libelle_etat($annonce['etat'])) ?></li>
            <?php endif; ?>
            <li><strong>Publiée</strong> <?= e(format_date_complete($annonce['date_publication'])) ?></li>
            <li><strong>Vendeur :</strong> <?= e($annonce['prenom_vendeur']) ?></li>
            <?php if ($auth->estConnecte()): ?>
                <li><strong>Téléphone :</strong>
                    <?= $annonce['telephone'] !== null ? e($annonce['telephone']) : 'non renseigné' ?></li>
            <?php else: ?>
                <li class="aide"><a href="<?= e($lien_connexion) ?>">Connectez-vous</a> pour voir le téléphone du vendeur.</li>
            <?php endif; ?>
        </ul>

        <div class="actions">
            <?php if ($auteur): ?>
                <a class="bouton" href="<?= e(url('modifier-annonce', ['id' => $id])) ?>">Modifier l'annonce</a>
                <a class="bouton bouton-secondaire" href="<?= e(url('photos-annonce', ['id' => $id])) ?>">Gérer les photos</a>
                <a class="bouton bouton-secondaire" href="<?= e(url('mes-annonces')) ?>">Mes annonces</a>
            <?php elseif ($auth->estConnecte()): ?>
                <a class="bouton"
                   href="<?= e(url('conversation', ['annonce' => $id, 'avec' => (int) $annonce['id_utilisateur']])) ?>">
                    Écrire à <?= e($annonce['prenom_vendeur']) ?></a>
                <form method="post" action="<?= e(url('favori')) ?>">
                    <?= Csrf::champ() ?>
                    <input type="hidden" name="id_annonce" value="<?= $id ?>">
                    <input type="hidden" name="action" value="<?= $favori ? 'retirer' : 'ajouter' ?>">
                    <button type="submit" class="bouton-secondaire">
                        <?= $favori ? '★ Retirer des favoris' : '☆ Ajouter aux favoris' ?></button>
                </form>
            <?php else: ?>
                <a class="bouton" href="<?= e($lien_connexion) ?>">Se connecter pour contacter le vendeur</a>
            <?php endif; ?>

            <?php if ($auth->estAdmin() && $annonce['statut'] !== 'retiree'): ?>
                <form method="post" action="<?= e(url('admin-retirer')) ?>"
                      data-confirmation="Retirer cette annonce du site ?">
                    <?= Csrf::champ() ?>
                    <input type="hidden" name="id_annonce" value="<?= $id ?>">
                    <button type="submit" class="bouton-danger">Retirer l'annonce (modération)</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<section class="section description">
    <h2>Description</h2>
    <p><?= nl2br(e($annonce['description'])) ?></p>
</section>
