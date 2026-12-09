<?php

namespace controllers\Router;

use controllers\CardController;
use controllers\Router\Route\RouteAddCard;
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
            "card" => new CardController($this->templates),
        ];
    }

    private function createRouteList()
    {
        $this->routeList = [
            "index"    => new RouteIndex($this->ctrlList["main"]),
            "add-card" => new RouteAddCard($this->ctrlList["card"]),
        ];
    }

    public function routing($get, $post)
    {
        $method = empty($post) ? 'GET' : 'POST';
        $params = empty($post) ? $get : $post;

        $action = $get[$this->action_key] ?? "index";

        // Jsp -> accueil
        if (!isset($this->routeList[$action])) {
            $action = "index";
        }

        $this->routeList[$action]->action($params, $method);
    }

    
}