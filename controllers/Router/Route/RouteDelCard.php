<?php

namespace controllers\Router\Route;

use controllers\CardController;
use controllers\Router\Route;
use Exception;

class RouteDelCard extends Route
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
            $idCard = $this->getParam($params, 'id', false);
        } catch (Exception $e) {
            $this->controller->deleteCardAndIndex();
            return;
        }
        $this->controller->deleteCardAndIndex($idCard);
    }

    public function post($params = [])
    {
        $this->get($params);
    }
}

?>