<?php
// Fait par : Yoann (administration)
/* Vue : tableau de bord.  Variables : $chiffres, $par_categorie, $prix_moyens, $sans_photo */
?>
<div class="titre-actions">
    <h1>Tableau de bord</h1>
    <a class="bouton" href="<?= e(url('admin-categories')) ?>">Gérer les catégories</a>
</div>

<div class="chiffres">
    <div class="chiffre"><strong><?= (int) $chiffres['nb_utilisateurs'] ?></strong> utilisateurs</div>
    <div class="chiffre"><strong><?= (int) $chiffres['nb_annonces'] ?></strong> annonces</div>
    <div class="chiffre"><strong><?= (int) $chiffres['nb_en_ligne'] ?></strong> en ligne</div>
    <div class="chiffre"><strong><?= (int) $chiffres['nb_messages'] ?></strong> messages</div>
</div>

<section class="section">
    <h2>Annonces par catégorie</h2>
    <table class="tableau">
        <thead>
            <tr>
                <th>Catégorie</th>
                <th>Nombre d'annonces (tous statuts)</th>
                <th>Prix moyen en ligne (hors dons)</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($par_categorie as $categorie): ?>
            <?php $id = (int) $categorie['id_categorie']; ?>
            <tr>
                <td><a href="<?= e(url('categorie', ['id' => $id])) ?>"><?= e($categorie['nom']) ?></a></td>
                <td><?= (int) $categorie['nb_annonces'] ?></td>
                <td><?= isset($prix_moyens[$id]) ? e(format_prix($prix_moyens[$id])) : '–' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="section">
    <h2>Annonces en ligne sans photo (<?= count($sans_photo) ?>)</h2>
    <?php if (empty($sans_photo)): ?>
        <p class="vide">Toutes les annonces en ligne ont au moins une photo.</p>
    <?php else: ?>
        <table class="tableau">
            <thead>
                <tr><th>Annonce</th><th>Auteur</th><th>Publiée</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($sans_photo as $annonce): ?>
                <tr>
                    <td><a href="<?= e(url('annonce', ['id' => (int) $annonce['id_annonce']])) ?>"><?= e($annonce['titre']) ?></a></td>
                    <td><?= e($annonce['prenom'] . ' ' . $annonce['nom']) ?></td>
                    <td><?= e(date('d/m/Y', strtotime($annonce['date_publication']))) ?></td>
                    <td>
                        <form method="post" action="<?= e(url('admin-retirer')) ?>"
                              data-confirmation="Retirer « <?= e($annonce['titre']) ?> » du site ?">
                            <?= Csrf::champ() ?>
                            <input type="hidden" name="id_annonce" value="<?= (int) $annonce['id_annonce'] ?>">
                            <input type="hidden" name="retour" value="admin">
                            <button type="submit" class="lien">Retirer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
