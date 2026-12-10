<?php
// Fait par : Kylian (favoris et messagerie)
/* Vue : messagerie (annonce, interlocuteur, dernier message, non lus).  Variables : $conversations */
?>
<h1>Messagerie</h1>

<?php if (empty($conversations)): ?>
    <p class="vide">Aucune conversation. Pour écrire à un vendeur, ouvrez la page de son annonce.</p>
<?php else: ?>
    <table class="tableau">
        <thead>
            <tr>
                <th>Annonce</th>
                <th>Interlocuteur</th>
                <th>Dernier message</th>
                <th>Non lus</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($conversations as $conv): ?>
            <?php $lien = url('conversation', ['annonce' => (int) $conv['id_annonce'], 'avec' => (int) $conv['id_interlocuteur']]); ?>
            <tr class="<?= $conv['nb_non_lus'] > 0 ? 'non-lu' : '' ?>">
                <td><?= e($conv['titre']) ?></td>
                <td><?= e($conv['prenom_interlocuteur']) ?></td>
                <td><?= e(format_date_complete($conv['dernier_message'])) ?></td>
                <td><?php if ($conv['nb_non_lus'] > 0): ?><span class="badge"><?= (int) $conv['nb_non_lus'] ?></span><?php else: ?>–<?php endif; ?></td>
                <td><a href="<?= e($lien) ?>">Ouvrir</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
