<?php
// Fait par : Kylian (favoris et messagerie)
/* Vue : mes favoris (du plus récent au plus ancien, avec le statut actuel).  Variables : $favoris */
?>
<h1>Mes favoris</h1>

<?php if (empty($favoris)): ?>
    <p class="vide">Vous n'avez aucune annonce en favori. Ajoutez-en depuis la page d'une annonce.</p>
<?php else: ?>
    <div class="grille-annonces">
        <?php foreach ($favoris as $annonce): ?>
            <?php
            $en_ligne = $annonce['statut'] === 'en_ligne';
            $lien = url('annonce', ['id' => (int) $annonce['id_annonce']]);
            ?>
            <div class="carte<?= $en_ligne ? '' : ' carte-inactive' ?>">
                <?php if ($en_ligne): ?><a href="<?= e($lien) ?>"><?php endif; ?>
                <img class="carte-image" src="<?= e(image_annonce($annonce['photo_principale'])) ?>" alt="<?= e($annonce['titre']) ?>">
                <?php if ($en_ligne): ?></a><?php endif; ?>
                <div class="carte-corps">
                    <div class="carte-categorie"><?= e($annonce['nom_categorie']) ?></div>
                    <div class="carte-titre">
                        <?php if ($en_ligne): ?>
                            <a href="<?= e($lien) ?>"><?= e($annonce['titre']) ?></a>
                        <?php else: ?>
                            <?= e($annonce['titre']) ?>
                        <?php endif; ?>
                    </div>
                    <div class="prix<?= (float) $annonce['prix'] == 0 ? ' prix-don' : '' ?>"><?= e(format_prix($annonce['prix'])) ?></div>
                    <div class="carte-infos">Ajoutée <?= e(format_date_courte($annonce['date_ajout'])) ?></div>
                    <div class="carte-pied">
                        <span class="statut statut-<?= e($annonce['statut']) ?>"><?= e(libelle_statut($annonce['statut'])) ?></span>
                        <form method="post" action="<?= e(url('favori')) ?>">
                            <?= Csrf::champ() ?>
                            <input type="hidden" name="id_annonce" value="<?= (int) $annonce['id_annonce'] ?>">
                            <input type="hidden" name="action" value="retirer">
                            <input type="hidden" name="retour" value="favoris">
                            <button type="submit" class="lien">Retirer</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
