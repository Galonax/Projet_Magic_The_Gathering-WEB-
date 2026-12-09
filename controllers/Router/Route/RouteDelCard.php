<?php

namespace controllers\Router\Route;

use controllers\MainController;
use controllers\Router\Route;
use Exception;

class RouteDelCard extends Route
{
    private MainController $controller;

    public function __construct(MainController $controller)
    {
        parent::__construct();
        $this->controller = $controller;
    }

    public function get($params = [])
    {
        try {
            $id = $this->getParam($params, 'id', false);
            $this->controller->index("La carte $id a bien été supprimée.");
        } catch (Exception $e) {
            $this->controller->index("Identifiant de carte manquant.");
        }
    }

    public function post($params = [])
    {
    }
}

?>