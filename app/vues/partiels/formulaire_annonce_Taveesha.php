<?php
// Fait par : Taveesha (annonces)
/*
 * Formulaire commun à « Publier » et « Modifier ».
 * Variables : $valeurs, $erreurs, $categories, $action (adresse), $bouton (texte du bouton),
 * $avec_photos (facultatif : champ d'envoi de photos, à la publication)
 */
$avec_photos = $avec_photos ?? false;
$etats = ['' => 'Sans objet (logement ou service)'];
foreach (AnnonceRepository::ETATS as $etat) {
    $etats[$etat] = libelle_etat($etat);
}
?>
<form class="formulaire" method="post" action="<?= e($action) ?>" novalidate<?= $avec_photos ? ' enctype="multipart/form-data"' : '' ?>>
    <?= Csrf::champ() ?>
    <?php partiel('erreurs', ['erreurs' => $erreurs]); ?>

    <div class="champ">
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" maxlength="100" required value="<?= e($valeurs['titre']) ?>">
    </div>
    <div class="champ">
        <label for="id_categorie">Catégorie</label>
        <select id="id_categorie" name="id_categorie" required>
            <option value="">Choisir une catégorie</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id_categorie'] ?>"
                    <?= CategorieRepository::sansEtat($categorie) ? 'data-sans-etat="1"' : '' ?>
                    <?= (string) $categorie['id_categorie'] === $valeurs['id_categorie'] ? 'selected' : '' ?>>
                    <?= e($categorie['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="champ">
        <label for="description">Description</label>
        <textarea id="description" name="description" required><?= e($valeurs['description']) ?></textarea>
    </div>
    <div class="champ">
        <label for="prix">Prix en € <span class="aide">(0 pour un don)</span></label>
        <input type="number" id="prix" name="prix" min="0" step="0.01" required value="<?= e($valeurs['prix']) ?>">
    </div>
    <div class="champ">
        <label for="ville">Ville</label>
        <input type="text" id="ville" name="ville" maxlength="50" required value="<?= e($valeurs['ville']) ?>">
    </div>
    <div class="champ" id="champ-etat">
        <label for="etat">État <span class="aide">(pour un objet ; « Sans objet » pour un logement ou un service)</span></label>
        <select id="etat" name="etat">
            <?php foreach ($etats as $valeur => $libelle): ?>
                <option value="<?= e((string) $valeur) ?>" <?= (string) $valeur === $valeurs['etat'] ? 'selected' : '' ?>>
                    <?= e($libelle) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <?php if ($avec_photos): ?>
        <div class="champ">
            <label for="photos">Photos <span class="aide">(facultatif : <?= PHOTOS_MAX ?> au plus, JPEG, PNG ou WebP, 2 Mo au plus chacune ; la première est la photo principale)</span></label>
            <input type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
        </div>
    <?php endif; ?>

    <button type="submit"><?= e($bouton) ?></button>
</form>
