<?php

namespace controllers;

use helpers\Message;
use services\CardService;
use services\LogService;
use Twig\Environment;

class MainController
{
    private Environment $templates;

    public function __construct(Environment $templates)
    {
        $this->templates = $templates;
    }

    public function index(?Message $message = null): void
    {
        $cardService = new CardService();
        $cards = $cardService->getAllCards();

        echo $this->templates->render('home.twig', [
            'username' => 'Galonax',
            'cards'    => $cards,
            'message'  => $message,
        ]);
    }

    public function displayLogs(?int $month = null, ?int $year = null): void
    {
        $logService = new LogService();
        $availableLogs = $logService->getAvailableLogs();

        // Par défaut : le mois le plus récent
        if (($month === null || $year === null) && !empty($availableLogs)) {
            $month = $availableLogs[0]['month'];
            $year  = $availableLogs[0]['year'];
        }

        $entries = [];
        $message = null;
        if ($month !== null && $year !== null) {
            try {
                $entries = $logService->getEntries($month, $year);
            } catch (\Throwable $e) {
                $message = Message::error($e->getMessage());
            }
        }

        echo $this->templates->render('logs.twig', [
            'logs'          => $availableLogs,
            'entries'       => $entries,
            'selectedMonth' => $month,
            'selectedYear'  => $year,
            'message'       => $message,
        ]);
    }

    public function displayLogin(): void
    {
        echo $this->templates->render('login.twig');
    }
}

?>