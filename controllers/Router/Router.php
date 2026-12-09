<?php

namespace controllers\Router;

use controllers\MainController;
use controllers\CardController;
use controllers\Router\Route\RouteAddCard;
use controllers\Router\Route\RouteAddExtension;
use controllers\Router\Route\RouteLogs;
use controllers\Router\Route\RouteLogin;
use controllers\Router\Route\RouteIndex;
use controllers\Router\Route\RouteEditCard;
use controllers\Router\Route\RouteDelCard;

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
        "index"              => new RouteIndex($this->ctrlList["main"]),
        "add-card"           => new RouteAddCard($this->ctrlList["card"]),
        "add-card-extension" => new RouteAddExtension($this->ctrlList["card"]),
        "logs"               => new RouteLogs($this->ctrlList["main"]),
        "login"              => new RouteLogin($this->ctrlList["main"]),
        "edit-card" => new RouteEditCard($this->ctrlList["card"]),
        "del-card"  => new RouteDelCard($this->ctrlList["main"]),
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

?>