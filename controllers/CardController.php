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

    public function displayAddCard(?string $idCard = null): void
    {
        echo $this->templates->render('add-card.twig', [
            'idCard' => $idCard,
        ]);
    }

    public function displayAddExtension(): void
    {
        echo $this->templates->render('add-extension.twig');
    }

}


?>