<?php
// Fait par : Taveesha (annonces)
/* Vue : mes annonces (tous statuts, lien de modification, changement de statut).  Variables : $annonces */
?>
<div class="titre-actions">
    <h1>Mes annonces</h1>
    <a class="bouton" href="<?= e(url('publier')) ?>">Publier une annonce</a>
</div>

<?php if (empty($annonces)): ?>
    <p class="vide">Vous n'avez encore publié aucune annonce.</p>
<?php else: ?>
    <table class="tableau">
        <thead>
            <tr>
                <th>Annonce</th>
                <th>Prix</th>
                <th>Publiée</th>
                <th>Statut</th>
                <th>Changer le statut</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($annonces as $annonce): ?>
            <?php $id = (int) $annonce['id_annonce']; ?>
            <tr>
                <td>
                    <a href="<?= e(url('annonce', ['id' => $id])) ?>"><?= e($annonce['titre']) ?></a>
                    <div class="aide"><?= e($annonce['nom_categorie']) ?> · <?= e($annonce['ville']) ?></div>
                </td>
                <td><?= e(format_prix($annonce['prix'])) ?></td>
                <td><?= e(date('d/m/Y', strtotime($annonce['date_publication']))) ?></td>
                <td><span class="statut statut-<?= e($annonce['statut']) ?>"><?= e(libelle_statut($annonce['statut'])) ?></span></td>
                <td>
                    <form class="ligne-formulaire" method="post" action="<?= e(url('statut-annonce')) ?>">
                        <?= Csrf::champ() ?>
                        <input type="hidden" name="id_annonce" value="<?= $id ?>">
                        <select name="statut" aria-label="Nouveau statut">
                            <?php foreach (AnnonceRepository::STATUTS as $statut): ?>
                                <option value="<?= e($statut) ?>" <?= $statut === $annonce['statut'] ? 'selected' : '' ?>>
                                    <?= e(libelle_statut($statut)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="bouton-secondaire">OK</button>
                    </form>
                </td>
                <td>
                    <a href="<?= e(url('modifier-annonce', ['id' => $id])) ?>">Modifier</a><br>
                    <a href="<?= e(url('photos-annonce', ['id' => $id])) ?>">Photos</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
