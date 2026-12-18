<?php

namespace controllers\Router\Route;

use controllers\CardController;
use controllers\Router\Route;
use helpers\Message;
use Exception;

class RouteEditCard extends Route
{
    private CardController $controller;

    public function __construct(CardController $controller)
    {
        parent::__construct();
        $this->controller = $controller;
    }

    // Affiche le formulaire prérempli
    public function get($params = [])
    {
        try {
            $idCard = $this->getParam($params, 'id', false);
        } catch (Exception $e) {
            $this->controller->displayAddCard(Message::error("Identifiant de carte introuvable."));
            return;
        }
        $this->controller->displayEditCard($idCard);
    }

    // Reçoit le formulaire et fait l'update
    public function post($params = [])
    {
        try {
            $data = [
                "id"          => $this->getParam($params, "id", false),
                "name"        => $this->getParam($params, "name", false),
                "cost"        => $this->getParam($params, "cost", false),
                "types"       => $this->getParam($params, "types", false),
                "rarity"      => $this->getParam($params, "rarity", false),
                "flavortext"  => $this->getParam($params, "flavortext", true),
                "textbox"     => $this->getParam($params, "textbox", true),
                "power"       => $this->getParam($params, "power", true),
                "toughness"   => $this->getParam($params, "toughness", true),
                "extension"   => intval($this->getParam($params, "extension", false)),
                "illustrator" => $this->getParam($params, "illustrator", false),
                "urlImg"      => $this->getParam($params, "urlImg", false),
            ];
        } catch (Exception $e) {
            $message = Message::error($e->getMessage());
            if (isset($params["id"]) && $params["id"] !== '') {
                $this->controller->displayEditCard($params["id"], $message);
            } else {
                $this->controller->displayAddCard($message);
            }
            return;
        }

        $this->controller->editCardAndIndex($data);
    }
}

?>