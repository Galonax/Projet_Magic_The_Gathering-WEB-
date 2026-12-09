<?php

namespace controllers\Router;

use controllers\MainController;
use controllers\Router\Route\RouteIndex;
use Twig\Environment;

class Router
{
    private array $routeList = [];
    private array $ctrlList = [];
    private string $action_key;
    private Environment $templates;

    public function __construct(Environment $templates, $name_of_action_key = "action")
    {
        $this->templates = $templates;
        $this->action_key = $name_of_action_key;
        $this->createControllerList();
        $this->createRouteList();
    }

    private function createControllerList()
    {
        $this->ctrlList = [
            "main" => new MainController($this->templates),
        ];
    }

    private function createRouteList()
    {
        $this->routeList = [
            "index" => new RouteIndex($this->ctrlList["main"]),
        ];
    }

    public function routing($get, $post)
    {
        // Pour l'étape 2.2, on va toujours vers l'index
        $method = empty($post) ? 'GET' : 'POST';
        $params = empty($post) ? $get : $post;

        $this->routeList["index"]->action($params, $method);
    }
}