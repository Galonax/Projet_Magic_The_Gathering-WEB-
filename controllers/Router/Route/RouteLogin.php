<?php

namespace controllers\Router\Route;

use controllers\MainController;
use controllers\Router\Route;
use Exception;

class RouteLogin extends Route
{
    private MainController $controller;

    public function __construct(MainController $controller)
    {
        parent::__construct();
        $this->controller = $controller;
    }

    public function get($params = [])
    {
        $this->controller->displayLogin();
    }

    public function post($params = [])
    {
    }
}

?>