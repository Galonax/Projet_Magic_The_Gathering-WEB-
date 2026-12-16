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


    public function getCardByID(string $id): Card
    {
        $data = $this->cardDAO->getByID($id); // lève l'exception si introuvable
        $card = new Card();
        $card->hydrate($data);
        return $card;
    }

    public function createCard(array $data): bool
    {
        $data['id'] = uniqid();

        $card = new Card();
        $card->hydrate($data);

        return $this->cardDAO->createCard($card) > 0;
    }

        public function deleteCard(string $id): bool
        {
            return $this->cardDAO->deleteCard($id) > 0;
        }

        public function updateCard(array $data): bool
        {
            $card = new Card();
            $card->hydrate($data);
            return $this->cardDAO->updateCard($card) > 0;
        }
}