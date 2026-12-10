<?php
// Fait par : Kylian (favoris et messagerie)
/*
 * Vue : une conversation, du plus ancien au plus récent, et le formulaire de réponse.
 * Variables : $annonce, $id_annonce, $id_autre, $prenom_autre, $moi, $messages, $erreurs, $contenu
 */
$adresse = url('conversation', ['annonce' => $id_annonce, 'avec' => $id_autre]);
?>
<p class="fil-ariane"><a href="<?= e(url('messagerie')) ?>">Messagerie</a> › <?= e($prenom_autre) ?></p>
<h1>Conversation avec <?= e($prenom_autre) ?></h1>
<p>Au sujet de l'annonce
    <a href="<?= e(url('annonce', ['id' => $id_annonce])) ?>"><?= e($annonce['titre']) ?></a>
    (<?= e(format_prix($annonce['prix'])) ?>)</p>

<div class="fil-messages">
    <?php if (empty($messages)): ?>
        <p class="vide">Aucun message pour l'instant. Écrivez le premier !</p>
    <?php endif; ?>
    <?php foreach ($messages as $message): ?>
        <?php $de_moi = (int) $message['id_expediteur'] === $moi; ?>
        <div class="message<?= $de_moi ? ' message-moi' : '' ?>">
            <strong><?= $de_moi ? 'Moi' : e($message['prenom_expediteur']) ?></strong>
            <p><?= nl2br(e($message['contenu'])) ?></p>
            <span class="message-date"><?= e(format_date_complete($message['date_envoi'])) ?></span>
        </div>
    <?php endforeach; ?>
</div>

<form class="formulaire formulaire-message" method="post" action="<?= e($adresse) ?>" novalidate>
    <?= Csrf::champ() ?>
    <?php partiel('erreurs', ['erreurs' => $erreurs]); ?>
    <div class="champ">
        <label for="contenu"><?= empty($messages) ? 'Votre message' : 'Répondre' ?></label>
        <textarea id="contenu" name="contenu" maxlength="2000" required><?= e($contenu) ?></textarea>
    </div>
    <button type="submit">Envoyer</button>
</form>
