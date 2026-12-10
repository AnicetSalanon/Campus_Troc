<?php
// Fait par : Tout le groupe (fichier commun)
/*
 * Connexion PDO unique à la base campus_troc.
 * index.php crée la connexion une seule fois, puis la donne à chaque contrôleur,
 * qui la passe au constructeur des classes Repository :  new AnnonceRepository($this->pdo)
 */

class BaseDeDonnees
{
    private static ?PDO $pdo = null;

    public static function connexion(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // une erreur SQL lève une exception
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // résultats en tableaux associatifs
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées
                ]);
            } catch (PDOException $e) {
                // Jamais le message brut de MySQL à l'écran
                error_log('Connexion BDD impossible : ' . $e->getMessage());
                http_response_code(500);
                exit('Le site est momentanément indisponible. Merci de réessayer plus tard.');
            }
        }
        return self::$pdo;
    }

    // Code d'erreur MySQL 1062 = valeur en double (contrainte UNIQUE), ex. email déjà utilisé
    public static function estDoublon(PDOException $e): bool
    {
        return isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062;
    }

    // Code d'erreur MySQL 1451 = ligne encore référencée par une clé étrangère, ex. catégorie non vide
    public static function estReferenceUtilisee(PDOException $e): bool
    {
        return isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1451;
    }
}
