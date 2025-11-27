<?php

namespace App\Database;

use App\Config\Config;
// use Exception;
use PDO;
use PDOException;

// Ce qu'on avait en pdo classique
// $host = "mysql:host=localhost;dbname=entreprise";
// $login = "root";
// $password = "root";
// $options = array(PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING);

// try {
//     $pdo = new PDO($host, $login, $password, $options);
// } catch (PDOException $e) {
//     echo "Erreur(s) : " . $e->getMessage();
//     exit;
// }

class Connection
{
    private static ?PDO $instance = null;

    // Empêche l'instanciation directe
    private function __construct() {}

    // Empêche le clonage
    private function __clone() {}

    // On promet de renvoyer un objet PDO
    public static function getInstance(): PDO
    {
        if (self::$instance == null) {
            try {
                $config = Config::getDatabase();

                // search and replace sprintf(remplace les %s, %s1, %s2, ...)
                $infosBDD = sprintf(
                    "mysql:host=%s;dbname=%s;charset=%s",
                    $config['host'],
                    $config['dbname'],
                    $config['charset']
                );

                $options = [
                    // Affiche les erreurs SQL
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    // Je veux un mode Fetch assoc
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // désactive le mode d'émulation des requêtes préparées de PDO
                    // force PDO à utiliser les requêtes préparées de manière native
                    //En gros :
                    // ---Avec `true` (émulation)
                    //     PHP : "Je prépare la requête"
                    //     PHP : "Je remplace ? par 'Dupont' moi-même" 
                    //     PHP : "J'envoie à MySQL : SELECT * FROM employes WHERE nom = 'Dupont'"
                    //     MySQL : "OK, j'exécute cette requête normale"
                    //     ```

                    //     --- Avec `false` (vraies requêtes préparées)
                    //     PHP : "Je prépare la requête"
                    //     PHP : "MySQL, tiens, prépare ça : SELECT * FROM employes WHERE nom = ?"
                    //     MySQL : "OK, je compile et je mets en cache"
                    //     PHP : "MySQL, exécute avec la valeur 'Dupont'"
                    //     MySQL : "OK, j'utilise la requête déjà compilée"

                    // Le problème avec true : PHP peut mal gérer certains charsets exotiques ou cas limites. MySQL est l'expert de ses propres règles, pas PHP.
                    //  Performance : MySQL met en cache les requêtes compilées = plus rapide
                    // A creuser ! p-e overkill (cf. Claude / Gemini)
                    PDO::ATTR_EMULATE_PREPARES => false
                ];

                self::$instance = new PDO(
                    $infosBDD,
                    $config['user'],
                    $config['password'],
                    $options
                );
            } catch (PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
                // En environnement réel ce serait plutot via des logs
                // error_log($e->getMessage());
                // throw new Exception("Erreur de connexion à la base de données");
            }
        }

        return self::$instance;
    }
}
