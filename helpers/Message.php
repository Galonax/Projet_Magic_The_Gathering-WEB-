<?php
namespace helpers;

class Message
{
    const MESSAGE_COLOR_SUCCESS = "green lighten-2";
    const MESSAGE_COLOR_ERROR   = "red lighten-2";
    const MESSAGE_COLOR_INFO    = "light-blue lighten-1";

    private string $message;
    private string $color;
    private string $title;

    public function __construct(
        string $message,
        string $color = self::MESSAGE_COLOR_INFO,
        string $title = "Message"
    ) {
        $this->message = $message;
        $this->color   = $color;
        $this->title   = $title;
    }

    public function getMessage(): string { return $this->message; }
    public function getColor(): string { return $this->color; }
    public function getTitle(): string { return $this->title; }

    // Raccourcis pour écrire moins de code dans les contrôleurs
    public static function success(string $message, string $title = "Succès"): self
    {
        return new self($message, self::MESSAGE_COLOR_SUCCESS, $title);
    }

    public static function error(string $message, string $title = "Erreur"): self
    {
        return new self($message, self::MESSAGE_COLOR_ERROR, $title);
    }

    public static function info(string $message, string $title = "Information"): self
    {
        return new self($message, self::MESSAGE_COLOR_INFO, $title);
    }
}