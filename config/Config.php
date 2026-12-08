<?php
namespace config;
use Exception;
  
class Config {
    private static $param;
    private static $mode = ConfigMode::DEBUGMODE;
    /**
     * Renvoie la valeur d'un paramètre de configuration
     * @throws Exception
     */
    public static function get($nom, $valeurParDefaut = null) : String|null {
        if (isset(self::getParameter()[$nom])) {
            $valeur = self::getParameter()[$nom];
        }
        else {
            $valeur = $valeurParDefaut;
        }
        return $valeur;
    }
    /**
     * Renvoie le tableau des paramètres en le chargeant au besoin
     * @throws Exception
     */
    private static function getParameter(): bool|array
    {
        if (self::$param == null) {
            switch (self::$mode) {
                case ConfigMode::DEBUGMODE:
                    $cheminFichier = "Config/dev.ini";
                    break;
                case ConfigMode::PRODMODE:
                    $cheminFichier = "Config/prod.ini";
                    break;
                case ConfigMode::TESTMODE:
                    $cheminFichier = "../Config/tests.ini"; // car doit partir du sous dossier /tests
                    break;
                default:
                    $cheminFichier = "Config/default.ini";
            }

            if (!file_exists($cheminFichier)) {
                throw new Exception("Aucun fichier de configuration trouvé");
            }
            else {
                self::$param = parse_ini_file($cheminFichier);
            }
        }
        return self::$param;
    }
    /**
     * @param ConfigMode $mode
     * @return void
     *
     * Change Config Mode and reset parameters
     */
    public static function setMode(ConfigMode $mode) : void{
        self::$mode = $mode;
        self::$param = null;
    }
}
