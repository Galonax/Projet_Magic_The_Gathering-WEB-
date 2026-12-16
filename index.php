<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "vendor/autoload.php";

use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;
use controllers\Router\Router;

$loader = new FilesystemLoader(__DIR__ . '/views');

$twig = new Environment($loader, [
    'debug' => true,
]);

$twig->addExtension(new DebugExtension());

try {
    $router = new Router($twig);
    $router->routing($_GET, $_POST);
} catch (Throwable $e) {
    http_response_code(500);
    echo $twig->render('error.twig', [
        'message' => $e->getMessage(),
    ]);
}
?>