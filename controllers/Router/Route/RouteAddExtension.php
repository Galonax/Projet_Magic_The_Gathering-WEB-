<?php

namespace controllers\Router\Route;

use controllers\CardController;
use controllers\Router\Route;
use helpers\Message;
use Exception;

class RouteAddExtension extends Route
{
    private CardController $controller;

    public function __construct(CardController $controller)
    {
        parent::__construct();
        $this->controller = $controller;
    }

    public function get($params = [])
    {
        $this->controller->displayAddExtension();
    }

    public function post($params = [])
    {
        try {
            // On renomme les champs du formulaire en name/code pour l'hydratation
            $data = [
                "name" => $this->getParam($params, "extensionName", false),
                "code" => $this->getParam($params, "extensionCode", false),
            ];
        } catch (Exception $e) {
            $this->controller->displayAddExtension(Message::error($e->getMessage()));
            return;
        }

        $this->controller->addExtension($data);
    }
}

?>