<?php
namespace services;

use Exception;

/**
 * Écrit et lit le journal des actions (un fichier par mois dans /logs).
 */
class LogService
{
    public const CREATE = 'CREATE';
    public const UPDATE = 'UPDATE';
    public const DELETE = 'DELETE';

    private const SEPARATOR = ' | ';
    private const MONTHS = [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
        5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
        9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
    ];

    private string $logDir;

    public function __construct(?string $logDir = null)
    {
        $this->logDir = $logDir ?? dirname(__DIR__) . '/logs';
    }

    /**
     * Ajoute une ligne au fichier du mois courant.
     * Format : date | SUCCESS/ERROR | ACTION | détails
     */
    public function log(string $action, bool $success, string $details): void
    {
        if (!is_dir($this->logDir)) {
            mkdir($this->logDir, 0775, true);
        }

        $line = implode(self::SEPARATOR, [
            date('Y-m-d H:i:s'),
            $success ? 'SUCCESS' : 'ERROR',
            $action,
            str_replace(["\r", "\n"], ' ', $details), // une action = une seule ligne
        ]) . PHP_EOL;

        file_put_contents(
            $this->getFilePath((int) date('n'), (int) date('Y')),
            $line,
            FILE_APPEND | LOCK_EX
        );
    }

    /**
     * Liste les mois pour lesquels un fichier existe, du plus récent au plus ancien.
     * @return array<int, array{month:int, year:int, label:string}>
     */
    public function getAvailableLogs(): array
    {
        $logs = [];
        foreach (glob($this->logDir . '/MTG_*.log') ?: [] as $path) {
            if (!preg_match('/^MTG_(\d{2})_(\d{4})\.log$/', basename($path), $m)) {
                continue;
            }
            $month = (int) $m[1];
            $year  = (int) $m[2];
            if ($month < 1 || $month > 12) {
                continue;
            }
            $logs[] = [
                'month' => $month,
                'year'  => $year,
                'label' => self::MONTHS[$month] . ' ' . $year,
            ];
        }

        usort($logs, fn($a, $b) => [$b['year'], $b['month']] <=> [$a['year'], $a['month']]);
        return $logs;
    }


    public function getEntries(int $month, int $year): array
    {
        if ($month < 1 || $month > 12 || $year < 2000 || $year > 2100) {
            throw new Exception("Période de log invalide.");
        }

        $path = $this->getFilePath($month, $year);
        if (!is_file($path)) {
            return [];
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        $entries = [];
        foreach (array_reverse($lines) as $line) {
            $parts = explode(self::SEPARATOR, $line, 4);
            if (count($parts) === 4) {
                $entries[] = [
                    'date'    => $parts[0],
                    'status'  => $parts[1],
                    'action'  => $parts[2],
                    'details' => $parts[3],
                ];
            }
        }
        return $entries;
    }

    private function getFilePath(int $month, int $year): string
    {
        return sprintf('%s/MTG_%02d_%04d.log', $this->logDir, $month, $year);
    }
}

?>