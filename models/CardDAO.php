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

    public function createCard(Card $card): int
    {
        $sql = 'insert into card
                (id, name, cost, types, flavortext, textbox, rarity, power, toughness, extension, illustrator, urlImg)
                values (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';

        $result = $this->execRequest($sql, [
            $card->getId(),
            $card->getName(),
            $card->getCost(),
            $card->getTypes(),
            $card->getFlavortext(),
            $card->getTextbox(),
            $card->getRarity(),
            $card->getPower(),
            $card->getToughness(),
            $card->getExtension()?->getId(),
            $card->getIllustrator(),
            $card->getUrlImg(),
        ]);

        return $result->rowCount();
    }

        public function deleteCard(string $id): int
        {
            $sql = 'delete from card where id = ?';
            $result = $this->execRequest($sql, [$id]);
            return $result->rowCount();
        }

        public function updateCard(Card $card): int
        {
            $sql = 'update card set
                        name = ?, cost = ?, types = ?, flavortext = ?, textbox = ?,
                        rarity = ?, power = ?, toughness = ?, extension = ?,
                        illustrator = ?, urlImg = ?
                    where id = ?';

            $result = $this->execRequest($sql, [
                $card->getName(), $card->getCost(), $card->getTypes(),
                $card->getFlavortext(), $card->getTextbox(), $card->getRarity(),
                $card->getPower(), $card->getToughness(), $card->getExtension()?->getId(),
                $card->getIllustrator(), $card->getUrlImg(),
                $card->getId(),
            ]);

            return $result->rowCount();
        }
}