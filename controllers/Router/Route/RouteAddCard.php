<?php

namespace controllers\Router\Route;
use Exception;

use controllers\CardController;
use controllers\Router\Route;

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
        // Vide, servira pour le formulaire
    }
}

?>