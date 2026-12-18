<?php
namespace models;

use config\Config;
use PDO;
use PDOStatement;

class BasePDODAO
{
    private ?PDO $db = null;

    /**
     * Exécute requête SQL
     */
    protected function execRequest(string $sql, ?array $params = null): PDOStatement|false
    {
        if ($params == null) {
            // Pas de paramètres : exécution directe
            $result = $this->getDB()->query($sql);
        } else {
            // Paramètres : requête préparée 
            $result = $this->getDB()->prepare($sql);
            $result->execute($params);
        }
        return $result;
    }

    /**
     * Renvoie la connexion PDO, en la créant si elle n'existe pas encore
     */
    private function getDB(): PDO
    {
        if ($this->db == null) {
            $this->db = new PDO(
                Config::get('dsn'),
                Config::get('user'),
                Config::get('pass'),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        }
        return $this->db;
    }
}