<?php
namespace controllers\Router\Route;

use Exception;
use controllers\CardController;
use controllers\Router\Route;
use helpers\Message;

class RouteAddCard extends Route
{
    private CardController $controller;

    public function __construct(CardController $controller)
    {
        parent::__construct();
        $this->controller = $controller;
    }

    public function get($params = [])
    {
        $this->controller->displayAddCard();
    }

    public function post($params = [])
    {
        try {
            $data = [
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
            $this->controller->displayAddCard(Message::error($e->getMessage()));
            return;
        }

        $this->controller->addCard($data);
    }
}