<?php

namespace controllers;

use Twig\Environment;

class CardController
{
    private Environment $templates;

    public function __construct(Environment $templates)
    {
        $this->templates = $templates;
    }

    public function displayAddCard(): void
    {
        echo $this->templates->render('add-card.twig');
    }

    public function displayAddExtension(): void
    {
        echo $this->templates->render('add-extension.twig');
    }
    
}


?>