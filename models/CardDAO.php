<?php
namespace models;

use Exception;
use PDO;

class CardDAO extends BasePDODAO
{
    // Récupère toutes les cartes

    public function getAll(): array
    {
        $sql = 'select * from card';
        $result = $this->execRequest($sql);
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère une carte par son id
     * @throws Exception si aucune carte ne correspond
     */
    
    public function getByID(string $id): array
    {
        $sql = 'select * from card where id = ?';
        $result = $this->execRequest($sql, [$id]);
        $card = $result->fetch(PDO::FETCH_ASSOC);

        if ($card === false) {
            throw new Exception("Aucune carte trouvée avec l'id " . $id);
        }
        return $card;
    }
}