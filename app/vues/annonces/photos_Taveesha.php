<?php
// Fait par : Taveesha (annonces)
/*
 * Vue : gérer les photos d'une annonce (ajout, ordre, suppression).
 * Variables : $annonce, $photos, $erreurs
 */
$id = (int) $annonce['id_annonce'];
$action = e(url('photos-annonce', ['id' => $id]));
$nb = count($photos);
?>
<p class="fil-ariane">
    <a href="<?= e(url('mes-annonces')) ?>">Mes annonces</a> ›
    <a href="<?= e(url('annonce', ['id' => $id])) ?>"><?= e($annonce['titre']) ?></a> › Photos
</p>
<div class="titre-actions">
    <h1>Photos de « <?= e($annonce['titre']) ?> »</h1>
    <a class="bouton bouton-secondaire" href="<?= e(url('modifier-annonce', ['id' => $id])) ?>">Modifier l'annonce</a>
</div>

<p class="aide"><?= $nb ?> photo<?= $nb > 1 ? 's' : '' ?> sur <?= PHOTOS_MAX ?>. La première est la photo principale,
    affichée sur les listes d'annonces.</p>

<?php if ($nb === 0): ?>
    <p class="vide">Cette annonce n'a pas encore de photo : l'image par défaut est affichée.</p>
<?php else: ?>
    <ol class="gestion-photos">
        <?php foreach ($photos as $i => $photo): ?>
            <li class="gestion-photo">
                <img src="<?= e(image_annonce($photo['chemin'])) ?>" alt="Photo <?= (int) $photo['ordre'] ?>">
                <div class="gestion-photo-actions">
                    <span class="aide"><?= $i === 0 ? 'Photo principale' : 'Photo ' . (int) $photo['ordre'] ?></span>
                    <?php if ($i > 0): ?>
                        <form method="post" action="<?= $action ?>">
                            <?= Csrf::champ() ?>
                            <input type="hidden" name="action" value="deplacer">
                            <input type="hidden" name="sens" value="monter">
                            <input type="hidden" name="id_photo" value="<?= (int) $photo['id_photo'] ?>">
                            <button type="submit" class="bouton-secondaire" title="Avancer">← Avancer</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($i < $nb - 1): ?>
                        <form method="post" action="<?= $action ?>">
                            <?= Csrf::champ() ?>
                            <input type="hidden" name="action" value="deplacer">
                            <input type="hidden" name="sens" value="descendre">
                            <input type="hidden" name="id_photo" value="<?= (int) $photo['id_photo'] ?>">
                            <button type="submit" class="bouton-secondaire" title="Reculer">Reculer →</button>
                        </form>
                    <?php endif; ?>
                    <form method="post" action="<?= $action ?>" data-confirmation="Supprimer cette photo ?">
                        <?= Csrf::champ() ?>
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id_photo" value="<?= (int) $photo['id_photo'] ?>">
                        <button type="submit" class="bouton-danger">Supprimer</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>

<?php if ($nb < PHOTOS_MAX): ?>
    <form class="formulaire section" method="post" action="<?= $action ?>" enctype="multipart/form-data" novalidate>
        <?= Csrf::champ() ?>
        <h2>Ajouter des photos</h2>
        <input type="hidden" name="action" value="ajouter">
        <?php partiel('erreurs', ['erreurs' => $erreurs]); ?>
        <div class="champ">
            <label for="photos">Photos <span class="aide">(encore <?= PHOTOS_MAX - $nb ?> au plus, JPEG, PNG ou WebP, 2 Mo au plus chacune)</span></label>
            <input type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
        </div>
        <button type="submit">Ajouter</button>
    </form>
<?php else: ?>
    <?php partiel('erreurs', ['erreurs' => $erreurs]); ?>
    <p class="aide section">L'annonce a déjà <?= PHOTOS_MAX ?> photos : supprimez-en une pour en ajouter une autre.</p>
<?php endif; ?>
