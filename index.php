<?php
require_once "vendor/autoload.php";

var_dump(\helpers\UUID::v7());
use config\Config;
use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;
use controllers\MainController;

$loader = new FilesystemLoader(__DIR__ . '/views');

$twig = new Environment($loader, [
    'debug' => true,
]);

$twig->addExtension(new DebugExtension());

require_once 'vendor/autoload.php';

$controller = new MainController($twig);
$controller->index();
?>