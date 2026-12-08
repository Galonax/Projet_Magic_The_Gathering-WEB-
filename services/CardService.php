<?php
namespace services;

use models\Card;
use models\CardDAO;
use Exception;

class CardService
{
    private CardDAO $cardDAO;

    public function __construct()
    {
        $this->cardDAO = new CardDAO();
    }

    /**
     * Renvoie toutes les cartes sous forme d'objets Card
     * @return Card[]
     */
    
    public function getAllCards(): array
    {
        $cards = [];
        foreach ($this->cardDAO->getAll() as $data) {
            $card = new Card();
            $card->hydrate($data);
            $cards[] = $card;
        }
        return $cards;
    }

    /**
     * Renvoie une carte par son id
     * @throws Exception si la carte n'existe pas
     */

    public function getCardByID(string $id): Card
    {
        $data = $this->cardDAO->getByID($id); // lève l'exception si introuvable
        $card = new Card();
        $card->hydrate($data);
        return $card;
    }
}