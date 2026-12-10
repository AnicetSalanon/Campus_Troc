# Campus Troc

Site d'annonces entre étudiants (vente, don, échange), en PHP 8 / MySQL 8 avec PDO,
organisé selon le modèle **MVC** avec des **classes d'accès aux données** (sujet 6.1 et 6.2),
avec l'envoi de photos par l'auteur d'une annonce (sujet 6.3).

## Installation (WampServer)

1. Copier le dossier du site dans `C:\wamp64\www\` (le nom du dossier n'a pas d'importance ;
   avec `Campus troc`, le site est à l'adresse http://localhost/Campus%20troc/).
2. Dans phpMyAdmin, importer `sql/campus_troc.sql` (base, tables et données de test),
   puis `sql/modifications.sql` (photos ajoutées depuis).
3. Si besoin, adapter la connexion MySQL dans `config.php` (`DB_HOST`, `DB_USER`, `DB_PASS` ; par défaut Wamp : `root`, sans mot de passe).
   L'adresse du site (`BASE_URL`) est calculée automatiquement.
4. Ouvrir http://localhost/ suivi du nom du dossier.

`sql/requetes.sql` contient les requêtes de référence de chaque page.

## Comptes de test

Tous les comptes ont le mot de passe **`Campus2026!`**.

| Rôle | Email |
|---|---|
| Administrateur | lucas.martin@campus.fr |
| Membre | lea.thomas@campus.fr |

## Le modèle MVC

Toutes les pages passent par **un point d'entrée unique**, `index.php`. La page demandée est
indiquée par le paramètre `route` : `index.php?route=annonce&id=3`.

```
Navigateur ──> index.php ──> Routeur ──> Contrôleur ──> Modèle (Repository) ──> base MySQL
                                              │
                                              └──> Vue, affichée dans le gabarit commun
```

1. **`index.php`** démarre la session, crée la connexion PDO et contient la table des routes.
2. **Le routeur** (`app/noyau/Routeur.php`) choisit le contrôleur et sa méthode.
3. **Le contrôleur** (`app/controleurs/`) vérifie les droits, lit le formulaire, appelle les modèles,
   puis affiche une vue ou redirige (POST/Redirect/GET).
4. **Le modèle** (`app/modeles/`) : une classe par table (`AnnonceRepository`, `UtilisateurRepository`…),
   qui reçoit l'objet PDO dans son constructeur et contient **toutes les requêtes SQL** de cette table.
5. **La vue** (`app/vues/`) ne contient que du HTML et l'affichage des variables (avec `e()`),
   sans aucune requête. Elle est placée dans **le gabarit commun** `app/vues/gabarit.php`
   (en-tête, menu, compteur de messages non lus, messages flash, pied de page).

Une annonce, une catégorie, une conversation ou une route qui n'existe pas lève l'exception
`PageIntrouvable` (page 404) ; un accès interdit lève `AccesInterdit` (page 403).
`index.php` les attrape et affiche la page d'erreur.

## Arborescence

```
index.php                 point d'entrée unique + table des routes
config.php                connexion MySQL et réglages du site
.htaccess                 DirectoryIndex index.php, pas de liste des dossiers
app/                      tout le code (fermé au navigateur par app/.htaccess)
  noyau/                  classes communes
    BaseDeDonnees.php       connexion PDO unique
    Routeur.php             route -> contrôleur et méthode
    Controleur.php          classe mère : afficher(), estPost() + CSRF, 404/403, pagination
    Authentification_Anicet.php   session, connexion, contrôle des droits
    Validateur.php          contrôle des champs de formulaire
    EnvoiPhotos_Taveesha.php  contrôle et enregistrement des photos envoyées
    Csrf.php, Flash.php     jeton CSRF, messages flash
    PageIntrouvable.php, AccesInterdit.php   exceptions 404 / 403
    aides.php               fonctions d'affichage (e(), url(), format_prix()…)
    chargeur.php            chargement automatique des classes
  modeles/                une classe Repository par table
  controleurs/            un contrôleur par partie du site
  vues/                   gabarit.php, partiels/ (morceaux réutilisés) et une vue par page
css/style.css             feuille de style unique, liée dans le gabarit
js/site.js                confirmations et champ « État » (confort uniquement)
images/, uploads/annonces/   image par défaut et photos des annonces (le dossier uploads/annonces/ doit être accessible en écriture)
sql/                      scripts SQL (fermé au navigateur)
```

## Répartition (fichiers nom_Prénom.php)

| Membre | Contrôleur | Modèles | Vues |
|---|---|---|---|
| Anicet | CompteControleur_Anicet (inscription, connexion, déconnexion, compte) | UtilisateurRepository_Anicet, classe Authentification_Anicet | vues/compte/*_Anicet |
| David | PublicControleur_David (accueil, catégorie, recherche, annonce) | AnnonceRepository_David_Taveesha et PhotoRepository_David_Taveesha (parties lecture) | vues/public/*_David, partiels *_David |
| Taveesha | AnnonceControleur_Taveesha (publier, mes annonces, modifier, statut, photos) | AnnonceRepository_David_Taveesha et PhotoRepository_David_Taveesha (parties gestion), classe EnvoiPhotos_Taveesha | vues/annonces/*_Taveesha, partiels/formulaire_annonce_Taveesha |
| Kylian | FavoriControleur_Kylian, MessagerieControleur_Kylian | FavoriRepository_Kylian, MessageRepository_Kylian | vues/favoris, vues/messagerie |
| Yoann | AdminControleur_Yoann (tableau de bord, catégories, retrait) | CategorieRepository_Yoann, StatistiqueRepository_Yoann | vues/admin/*_Yoann |

Fichiers communs (sans prénom) : `index.php`, `config.php`, `app/noyau/*` (sauf Authentification), `gabarit.php`, `erreurs/`, `partiels/erreurs.php`, `partiels/pagination.php`.

## Les routes

| Route | Page | Accès |
|---|---|---|
| (aucune) ou `accueil` | Accueil, 10 annonces par page | tous |
| `categorie`, `categorie&id=` | Catégories / annonces d'une catégorie | tous |
| `recherche` | Recherche | tous |
| `annonce&id=` | Page d'une annonce | tous (hors ligne : auteur et admins) |
| `inscription`, `connexion` | Création de compte, connexion | visiteurs |
| `deconnexion` | Déconnexion (bouton, POST) | connectés |
| `compte` | Mon compte | connectés |
| `publier`, `mes-annonces`, `modifier-annonce&id=`, `statut-annonce` | Annonces de l'utilisateur | connectés (auteur seulement) |
| `photos-annonce&id=` | Gérer les photos : ajout (5 au plus), ordre, suppression | connectés (auteur seulement) |
| `favoris`, `favori` | Mes favoris, ajout/retrait | connectés |
| `messagerie`, `conversation&annonce=&avec=` | Messagerie | connectés (les 2 participants) |
| `admin`, `admin-categories`, `admin-retirer` | Administration | administrateurs |

## Règles appliquées

- PDO avec requêtes préparées, uniquement dans les classes de `app/modeles/` ; transaction lors de la suppression d'un compte.
- Mots de passe hachés avec `password_hash()` et vérifiés avec `password_verify()` ; identifiant de session régénéré à la connexion.
- Toute donnée affichée passe par `htmlspecialchars()` (fonction `e()`).
- Formulaires en POST puis redirection (POST/Redirect/GET) ; un formulaire refusé est réaffiché avec les erreurs et les valeurs saisies.
- Droits contrôlés côté serveur par la classe `Authentification` : seul l'auteur modifie son annonce,
  seuls les deux participants lisent une conversation, seuls les administrateurs accèdent à l'administration.
- Les erreurs SQL attendues (email déjà utilisé, catégorie encore utilisée) donnent un message clair.
- Photos dans `uploads/annonces/` ; une image par défaut (`images/defaut.svg`) s'affiche quand le fichier n'existe pas.

## Améliorations réalisées

- **Classes d'accès aux données** (sujet 6.1) : une classe Repository par table, plus `Authentification` et `Validateur`.
- **Modèle MVC** (sujet 6.2) : point d'entrée unique, routeur, contrôleurs, vues et gabarit commun.
- **Envoi de photos** (sujet 6.3) : l'auteur joint jusqu'à 5 photos en publiant son annonce, puis les ajoute,
  les réordonne et les supprime depuis « Gérer les photos » (route `photos-annonce`). Contrôles en PHP :
  vraie image JPEG, PNG ou WebP (lue dans le contenu du fichier), 2 Mo au plus, 5 photos au plus par annonce.
  Le fichier est renommé (`numéro de l'annonce_partie aléatoire.jpg`), jamais enregistré sous le nom choisi par l'utilisateur.
  L'annonce et ses photos sont enregistrées dans une transaction. Les photos de test fournies avec le site ne sont jamais
  effacées du disque ; une photo envoyée est effacée quand on la supprime ou quand son auteur supprime son compte.
- **Protection CSRF** (sujet 6.3) : chaque formulaire en POST contient un jeton secret (`Csrf::champ()`),
  vérifié par `$this->estPost()` dans les contrôleurs.
- **Pagination** (sujet 6.3) de l'accueil, des catégories et de la recherche : 10 annonces par page (`NB_PAR_PAGE`).
- **Déconnexion par un bouton** (POST + jeton) : un simple lien ne peut pas déconnecter l'utilisateur.
- **Retour à la page demandée** après la connexion.
- **Confirmation** avant la suppression du compte, d'une catégorie ou le retrait d'une annonce (`js/site.js`).
- **Formulaire d'annonce** : le champ « État » est masqué pour un logement ou un service (`js/site.js`).
  Les règles restent contrôlées en PHP : le site fonctionne aussi sans JavaScript.
