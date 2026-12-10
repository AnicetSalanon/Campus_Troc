<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Gabarit commun à toutes les pages : en-tête, menu, messages flash, contenu, pied de page.
 * Affiché par Controleur::afficher(), qui prépare :
 *     $titre_page, $utilisateur, $nb_non_lus, $flashs, $contenu (la vue de la page), $auth
 * Le décor de Noël s'affiche si DECOR_NOEL vaut true (config.php).
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre_page) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <?php if (DECOR_NOEL): ?>
        <link rel="stylesheet" href="<?= e(asset('css/noel.css')) ?>">
    <?php endif; ?>
</head>
<body<?= DECOR_NOEL ? ' class="noel"' : '' ?>>
<header class="entete">
    <div class="entete-ligne">
        <a class="logo" href="<?= e(url()) ?>">
            <span class="logo-icone">CT</span>
            <span class="logo-texte">Campus Troc</span>
        </a>
        <nav class="menu">
            <a href="<?= e(url('categorie')) ?>">Catégories</a>
            <a href="<?= e(url('recherche')) ?>">Recherche</a>
            <?php if ($utilisateur !== null): ?>
                <a href="<?= e(url('mes-annonces')) ?>">Mes annonces</a>
                <a href="<?= e(url('favoris')) ?>">Mes favoris</a>
                <a href="<?= e(url('messagerie')) ?>">
                    Messagerie<?php if ($nb_non_lus > 0): ?> <span class="badge"><?= (int) $nb_non_lus ?></span><?php endif; ?>
                </a>
                <?php if ($auth->estAdmin()): ?>
                    <a href="<?= e(url('admin')) ?>">Administration</a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>
    </div>
    <div class="entete-ligne entete-compte">
        <?php if ($utilisateur !== null): ?>
            <span class="bonjour">Bonjour, <?= e($utilisateur['prenom']) ?></span>
            <a href="<?= e(url('compte')) ?>">Mon compte</a>
            <form class="form-deconnexion" method="post" action="<?= e(url('deconnexion')) ?>">
                <?= Csrf::champ() ?>
                <button type="submit" class="lien-menu">Déconnexion</button>
            </form>
        <?php else: ?>
            <a href="<?= e(url('connexion')) ?>">Connexion</a>
            <a href="<?= e(url('inscription')) ?>">Inscription</a>
        <?php endif; ?>
        <a class="bouton" href="<?= e(url('publier')) ?>">Publier une annonce</a>
    </div>
</header>
<?php if (DECOR_NOEL): ?>
    <p class="noel-message">Joyeuses fêtes de fin d'année sur Campus Troc !</p>
<?php endif; ?>

<main class="contenu">
    <?php foreach ($flashs as $flash): ?>
        <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

    <?= $contenu ?>
</main>

<footer class="pied">
    <span>Campus Troc – Bureau des élèves</span>
    <span>Projet PHP – Bachelor 1</span>
</footer>
<script src="<?= e(asset('js/site.js')) ?>"></script>
<?php if (DECOR_NOEL): ?>
    <script src="<?= e(asset('js/noel.js')) ?>"></script>
<?php endif; ?>
</body>
</html>
