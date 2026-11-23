<?php
require_once "vendor/autoload.php";

var_dump(\helpers\UUID::v7());

use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;

$loader = new FilesystemLoader(__DIR__ . '/views');

$twig = new Environment($loader, [
    'debug' => true,
]);

$twig->addExtension(new DebugExtension());

echo $twig->render('home.twig',["username" =>'carte',"Titre"=>'Mon_super_site']);
?>