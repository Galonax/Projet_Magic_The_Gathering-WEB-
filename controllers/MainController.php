<?php

namespace controllers;

use services\CardService;
use Twig\Environment;

class MainController
{
    private Environment $templates;

    public function __construct(Environment $templates)
    {
        $this->templates = $templates;
    }

    public function index(?string $message = null): void
    {
        $cardService = new CardService();
        $cards = $cardService->getAllCards();

        echo $this->templates->render('home.twig', [
            'username' => 'your_name',
            'cards'    => $cards,
            'message'  => $message,
        ]);
    }

    public function displayLogs(): void
    {
        echo $this->templates->render('logs.twig');
    }

    public function displayLogin(): void
    {
        echo $this->templates->render('login.twig');
    }
} 
?>