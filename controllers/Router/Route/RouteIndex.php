<?php

namespace controllers\Router\Route;
use Exception;

use controllers\MainController;
use controllers\Router\Route;
class RouteIndex extends Route
{
    private MainController $controller;

    public function __construct(MainController $controller)
    {
        parent::__construct();
        $this->controller = $controller;
    }

    public function get($params = [])
    {
        $this->controller->index();
    }

    public function post($params = [])
    {
        $this->controller->index();
    }
}

?>