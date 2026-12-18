<?php
namespace services;

use models\Card;
use models\CardDAO;
use models\Extension;
use models\ExtensionDAO;

class CardService
{
    private CardDAO $cardDAO;
    private ExtensionDAO $extensionDAO;

    /** @var Extension[] Cache id => Extension, pour éviter une requête par carte */
    private array $extensionCache = [];

    public function __construct()
    {
        $this->cardDAO = new CardDAO();
        $this->extensionDAO = new ExtensionDAO();
    }

    /** @return Card[] */
    public function getAllCards(): array
    {
        $cards = [];
        foreach ($this->cardDAO->getAll() as $data) {
            $cards[] = $this->buildCard($data);
        }
        return $cards;
    }

    public function getCardByID(string $id): Card
    {
        return $this->buildCard($this->cardDAO->getByID($id)); // lève l'exception si introuvable
    }

    public function createCard(array $data): bool
    {
        $data['id'] = uniqid();
        return $this->cardDAO->createCard($this->buildCard($data)) > 0;
    }

    public function deleteCard(string $id): bool
    {
        return $this->cardDAO->deleteCard($id) > 0;
    }

    public function updateCard(array $data): bool
    {
        return $this->cardDAO->updateCard($this->buildCard($data)) > 0;
    }

    /**
     * Fabrique une Card complète : remplace l'id d'extension par un objet Extension
     * avant l'hydratation.
     */
    private function buildCard(array $data): Card
    {
        if (isset($data['extension']) && !($data['extension'] instanceof Extension)) {
            $data['extension'] = $this->getExtension((int) $data['extension']);
        }

        $card = new Card();
        $card->hydrate($data);
        return $card;
    }

    private function getExtension(int $id): Extension
    {
        if (!isset($this->extensionCache[$id])) {
            $this->extensionCache[$id] = new Extension($this->extensionDAO->getByID($id));
        }
        return $this->extensionCache[$id];
    }
}