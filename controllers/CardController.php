<?php

namespace controllers;

use helpers\Message;
use services\CardService;
use Twig\Environment;

class CardController
{
    private Environment $templates;
    private MainController $mainController;

    public function __construct(Environment $templates)
    {
        $this->templates = $templates;
        $this->mainController = new MainController($templates);
    }

    // Formulaire vide (ajout)
    public function displayAddCard(?Message $message = null): void
    {
        echo $this->templates->render('add-card.twig', [
            'idCard'  => null,
            'card'    => null,
            'message' => $message,
        ]);
    }

    // Formulaire prérempli (édition)
    public function displayEditCard(string $idCard, ?Message $message = null): void
    {
        try {
            $cardService = new CardService();
            $card = $cardService->getCardByID($idCard);
        } catch (\Throwable $e) {
            $this->displayAddCard(Message::error("Carte introuvable : " . $e->getMessage()));
            return;
        }

        echo $this->templates->render('add-card.twig', [
            'idCard'  => $idCard,
            'card'    => $card,
            'message' => $message,
        ]);
    }

    public function displayAddExtension(): void
    {
        echo $this->templates->render('add-extension.twig');
    }

    public function addCard(array $data): void
    {
        $data = $this->normalizeNumbers($data);

        try {
            $cardService = new CardService();
            $message = $cardService->createCard($data)
                ? Message::success("La carte {$data['name']} a bien été créée.")
                : Message::error("La carte {$data['name']} n'a pas pu être créée.");
        } catch (\Throwable $e) {
            $message = Message::error("Erreur lors de la création : " . $e->getMessage());
        }

        $this->mainController->index($message);
    }

    public function editCardAndIndex(array $data): void
    {
        $data = $this->normalizeNumbers($data);

        try {
            $cardService = new CardService();
            $message = $cardService->updateCard($data)
                ? Message::success("La carte {$data['name']} a bien été modifiée.")
                : Message::info("La carte {$data['name']} n'a pas été modifiée (aucun changement détecté).");
        } catch (\Throwable $e) {
            $message = Message::error("Erreur lors de la modification : " . $e->getMessage());
        }

        $this->mainController->index($message);
    }

    public function deleteCardAndIndex(?string $idCard = null): void
    {
        if ($idCard === null) {
            $message = Message::error("Aucun identifiant de carte n'a été fourni.");
        } else {
            try {
                $cardService = new CardService();
                $card = $cardService->getCardByID($idCard); // lève une exception si la carte n'existe pas
                $name = $card->getName();
                $message = $cardService->deleteCard($idCard)
                    ? Message::success("La carte $name a bien été supprimée.")
                    : Message::error("La carte $name n'a pas pu être supprimée.");
            } catch (\Throwable $e) {
                $message = Message::error("Erreur lors de la suppression : " . $e->getMessage());
            }
        }

        $this->mainController->index($message);
    }

    // Transforme '' en null et le reste en int pour power et toughness
    private function normalizeNumbers(array $data): array
    {
        foreach (['power', 'toughness'] as $field) {
            $data[$field] = (!isset($data[$field]) || $data[$field] === '') ? null : (int) $data[$field];
        }
        return $data;
    }
}