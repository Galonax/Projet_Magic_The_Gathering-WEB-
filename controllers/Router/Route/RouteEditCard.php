<?php

namespace controllers\Router\Route;

use controllers\CardController;
use controllers\Router\Route;
use Exception;

class RouteEditCard extends Route
{
    private CardController $controller;

    public function __construct(CardController $controller)
    {
        parent::__construct();
        $this->controller = $controller;
    }

    public function get($params = [])
    {
        try {
            $id = $this->getParam($params, 'id', false);
        } catch (Exception $e) {
            $id = null;
        }
        $this->controller->displayAddCard($id);
    }

    public function post($params = [])
    {
    }
}

?>