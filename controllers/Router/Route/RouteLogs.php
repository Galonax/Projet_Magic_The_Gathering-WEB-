<?php

namespace controllers\Router\Route;

use controllers\MainController;
use controllers\Router\Route;
use Exception;

class RouteLogs extends Route
{
    private MainController $controller;

    public function __construct(MainController $controller)
    {
        parent::__construct();
        $this->controller = $controller;
    }

    // index.php?action=logs&month=12&year=2026 (les deux paramètres sont facultatifs)
    public function get($params = [])
    {
        try {
            $month = (int) $this->getParam($params, 'month', false);
            $year  = (int) $this->getParam($params, 'year', false);
        } catch (Exception $e) {
            $this->controller->displayLogs();
            return;
        }
        $this->controller->displayLogs($month, $year);
    }

    public function post($params = [])
    {
        $this->get($params);
    }
}

?>