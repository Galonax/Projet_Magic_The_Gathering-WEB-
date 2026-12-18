<?php

namespace controllers;

use helpers\Message;
use services\CardService;
use services\ExtensionService;
use services\LogService;
use Twig\Environment;

class CardController
{
    private Environment $templates;
    private MainController $mainController;
    private LogService $logService;

    public function __construct(Environment $templates)
    {
        $this->templates = $templates;
        $this->mainController = new MainController($templates);
        $this->logService = new LogService();
    }

    // Formulaire vide (ajout)
    public function displayAddCard(?Message $message = null): void
    {
        echo $this->templates->render('add-card.twig', [
            'idCard'     => null,
            'card'       => null,
            'extensions' => $this->getExtensions(),
            'message'    => $message,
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
            'idCard'     => $idCard,
            'card'       => $card,
            'extensions' => $this->getExtensions(),
            'message'    => $message,
        ]);
    }

    public function displayAddExtension(?Message $message = null): void
    {
        echo $this->templates->render('add-extension.twig', [
            'message' => $message,
        ]);
    }

    public function addCard(array $data): void
    {
        $data = $this->normalizeNumbers($data);

        try {
            $cardService = new CardService();
            $success = $cardService->createCard($data);
            $this->logService->log(LogService::CREATE, $success, "Carte {$data['name']}");

            $message = $success
                ? Message::success("La carte {$data['name']} a bien été créée.")
                : Message::error("La carte {$data['name']} n'a pas pu être créée.");
        } catch (\Throwable $e) {
            $this->logService->log(LogService::CREATE, false, "Carte {$data['name']} : " . $e->getMessage());
            $message = Message::error("Erreur lors de la création : " . $e->getMessage());
        }

        $this->mainController->index($message);
    }

    public function addExtension(array $data): void
    {
        try {
            $extensionService = new ExtensionService();
            $success = $extensionService->createExtension($data);
            $this->logService->log(LogService::CREATE, $success, "Extension {$data['name']}");

            $message = $success
                ? Message::success("L'extension {$data['name']} a bien été créée.")
                : Message::error("L'extension {$data['name']} n'a pas pu être créée.");
        } catch (\Throwable $e) {
            $this->logService->log(LogService::CREATE, false, "Extension {$data['name']} : " . $e->getMessage());
            $message = Message::error("Erreur lors de la création de l'extension : " . $e->getMessage());
        }

        $this->mainController->index($message);
    }

    public function editCardAndIndex(array $data): void
    {
        $data = $this->normalizeNumbers($data);

        try {
            $cardService = new CardService();
            $success = $cardService->updateCard($data);
            // updateCard renvoie false quand rien n'a changé : ce n'est pas une erreur
            $this->logService->log(
                LogService::UPDATE,
                true,
                "Carte {$data['name']} ({$data['id']})" . ($success ? '' : ' : aucun changement')
            );

            $message = $success
                ? Message::success("La carte {$data['name']} a bien été modifiée.")
                : Message::info("La carte {$data['name']} n'a pas été modifiée (aucun changement détecté).");
        } catch (\Throwable $e) {
            $this->logService->log(LogService::UPDATE, false, "Carte {$data['name']} ({$data['id']}) : " . $e->getMessage());
            $message = Message::error("Erreur lors de la modification : " . $e->getMessage());
        }

        $this->mainController->index($message);
    }

    public function deleteCardAndIndex(?string $idCard = null): void
    {
        if ($idCard === null) {
            $this->logService->log(LogService::DELETE, false, "Aucun identifiant de carte fourni");
            $message = Message::error("Aucun identifiant de carte n'a été fourni.");
        } else {
            try {
                $cardService = new CardService();
                $card = $cardService->getCardByID($idCard); // lève une exception si la carte n'existe pas
                $name = $card->getName();
                $success = $cardService->deleteCard($idCard);
                $this->logService->log(LogService::DELETE, $success, "Carte $name ($idCard)");

                $message = $success
                    ? Message::success("La carte $name a bien été supprimée.")
                    : Message::error("La carte $name n'a pas pu être supprimée.");
            } catch (\Throwable $e) {
                $this->logService->log(LogService::DELETE, false, "Carte $idCard : " . $e->getMessage());
                $message = Message::error("Erreur lors de la suppression : " . $e->getMessage());
            }
        }

        $this->mainController->index($message);
    }

    /** @return \models\Extension[] */
    private function getExtensions(): array
    {
        $extensionService = new ExtensionService();
        return $extensionService->getAllExtensions();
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

?>