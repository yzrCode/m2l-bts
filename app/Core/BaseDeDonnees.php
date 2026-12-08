<?php
// Connexion à MySQL. Patron Singleton : une seule connexion PDO est ouverte par requête HTTP,
// même si plusieurs dépôts en ont besoin.
class BaseDeDonnees
{
    private static ?PDO $connexion = null;

    // Constructeur privé : on ne peut pas écrire "new BaseDeDonnees()".
    private function __construct()
    {
    }

    public static function obtenirConnexion(): PDO
    {
        if (self::$connexion === null) {
            $config = require CHEMIN_APP . '/Config/config.php';
            $dsn = 'mysql:host=' . $config['hote'] . ';port=' . $config['port']
                . ';dbname=' . $config['base'] . ';charset=utf8mb4';

            self::$connexion = new PDO($dsn, $config['utilisateur'], $config['mot_de_passe']);
            // Une erreur SQL déclenche une exception au lieu d'échouer en silence.
            self::$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }

        return self::$connexion;
    }
}
