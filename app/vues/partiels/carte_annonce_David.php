<?php
// Fait par : David (pages publiques)
/* Carte d'une annonce (accueil, catégorie, recherche).  Variables : $annonce, $avec_statut (facultatif) */
$don = (float) $annonce['prix'] == 0;
?>
<a class="carte" href="<?= e(url('annonce', ['id' => (int) $annonce['id_annonce']])) ?>">
    <img class="carte-image" src="<?= e(image_annonce($annonce['photo_principale'] ?? null)) ?>"
         alt="<?= e($annonce['titre']) ?>">
    <div class="carte-corps">
        <div class="carte-categorie"><?= e($annonce['nom_categorie']) ?></div>
        <div class="carte-titre"><?= e($annonce['titre']) ?></div>
        <div class="prix<?= $don ? ' prix-don' : '' ?>"><?= e(format_prix($annonce['prix'])) ?></div>
        <div class="carte-infos">
            <?= e($annonce['ville']) ?> · <?= e(format_date_courte($annonce['date_publication'])) ?>
        </div>
        <?php if (!empty($avec_statut)): ?>
            <span class="statut statut-<?= e($annonce['statut']) ?>"><?= e(libelle_statut($annonce['statut'])) ?></span>
        <?php endif; ?>
    </div>
</a>
