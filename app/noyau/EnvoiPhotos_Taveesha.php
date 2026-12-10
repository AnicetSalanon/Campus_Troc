<?php
// Fait par : Taveesha (annonces)
/*
 * Classe EnvoiPhotos : contrôle et enregistrement des photos envoyées par un formulaire
 * (<input type="file" name="photos[]" multiple>).
 * Aucune requête SQL ici : les lignes de la table photo sont écrites par PhotoRepository.
 *
 *     $envoi = new EnvoiPhotos($_FILES['photos'] ?? null);
 *     $envoi->valider($validateur, $places_libres);
 *     $chemin = $envoi->enregistrer($fichier, $id_annonce);   // pour chaque fichier
 */

class EnvoiPhotos
{
    // Types d'images acceptés (détectés dans le contenu du fichier, pas dans son nom)
    private const TYPES = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_WEBP => 'webp',
    ];

    /** @var array<int, array{nom: string, tmp: string, erreur: int, taille: int}> */
    private array $fichiers = [];

    // Lit le tableau $_FILES['photos'] ; les champs laissés vides sont ignorés
    public function __construct(?array $envoi)
    {
        if (!isset($envoi['name']) || !is_array($envoi['name'])) {
            return;
        }
        foreach ($envoi['name'] as $i => $nom) {
            if (($envoi['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $this->fichiers[] = [
                'nom'    => (string) $nom,
                'tmp'    => (string) ($envoi['tmp_name'][$i] ?? ''),
                'erreur' => (int) $envoi['error'][$i],
                'taille' => (int) ($envoi['size'][$i] ?? 0),
            ];
        }
    }

    public function estVide(): bool
    {
        return empty($this->fichiers);
    }

    public function fichiers(): array
    {
        return $this->fichiers;
    }

    /*
     * Contrôle chaque fichier (envoi réussi, taille, vraie image JPEG / PNG / WebP)
     * et le nombre de photos ; les erreurs sont ajoutées au Validateur.
     */
    public function valider(Validateur $v, int $places_libres): void
    {
        if (count($this->fichiers) > $places_libres) {
            $v->ajouter($places_libres === 0
                ? 'Cette annonce a déjà ' . PHOTOS_MAX . ' photos : supprimez-en une avant d\'en ajouter.'
                : 'Vous pouvez ajouter ' . $places_libres . ' photo' . ($places_libres > 1 ? 's' : '')
                  . ' au plus (' . PHOTOS_MAX . ' par annonce).');
        }
        foreach ($this->fichiers as $f) {
            $nom = '« ' . $f['nom'] . ' »';
            if ($f['erreur'] === UPLOAD_ERR_INI_SIZE || $f['erreur'] === UPLOAD_ERR_FORM_SIZE
                || $f['taille'] > PHOTO_TAILLE_MAX) {
                $v->ajouter('La photo ' . $nom . ' est trop lourde (2 Mo au plus).');
            } elseif ($f['erreur'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp'])) {
                $v->ajouter('La photo ' . $nom . ' n\'a pas pu être envoyée. Merci de réessayer.');
            } elseif ($this->typeImage($f['tmp']) === null) {
                $v->ajouter('Le fichier ' . $nom . ' n\'est pas une image JPEG, PNG ou WebP.');
            }
        }
    }

    /*
     * Déplace le fichier envoyé dans uploads/annonces/ sous un nom nouveau
     * (numéro de l'annonce + partie aléatoire : jamais le nom choisi par l'utilisateur)
     * et renvoie son chemin depuis la racine du site, par exemple uploads/annonces/12_a1b2c3d4e5f6.jpg
     */
    public function enregistrer(array $fichier, int $id_annonce): string
    {
        $extension = self::TYPES[$this->typeImage($fichier['tmp'])];
        $chemin = DOSSIER_PHOTOS . $id_annonce . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
        if (!move_uploaded_file($fichier['tmp'], self::racine() . $chemin)) {
            throw new RuntimeException('Impossible d\'enregistrer la photo.');
        }
        return $chemin;
    }

    /*
     * Supprime le fichier d'une photo envoyée par le formulaire.
     * Les photos de test fournies avec le site (ex. 12_1.jpg) ne sont jamais effacées du disque :
     * seul leur lien avec l'annonce est supprimé dans la base.
     */
    public static function supprimerFichier(string $chemin): void
    {
        $motif = '#^' . preg_quote(DOSSIER_PHOTOS, '#') . '\d+_[0-9a-f]{12}\.(jpg|png|webp)$#';
        if (preg_match($motif, $chemin) && is_file(self::racine() . $chemin)) {
            unlink(self::racine() . $chemin);
        }
    }

    // Type de l'image lu dans le contenu du fichier, null si ce n'est pas une image acceptée
    private function typeImage(string $fichier): ?int
    {
        $infos = @getimagesize($fichier);
        if ($infos === false || !isset(self::TYPES[$infos[2]])) {
            return null;
        }
        return $infos[2];
    }

    // Dossier racine du site sur le disque
    private static function racine(): string
    {
        return dirname(__DIR__, 2) . '/';
    }
}
