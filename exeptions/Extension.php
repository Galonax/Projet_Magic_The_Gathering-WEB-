<?php
namespace models;

class Extension
{
    private ?int $id = null;
    private string $name;
    private string $code;

    public function __construct(array $data = [])
    {
        $this->hydrate($data);
    }

    public function hydrate(array $data): void
    {
        foreach ($data as $key => $value) {
            $method = 'set' . ucfirst($key);
            if (method_exists($this, $method)) {
                $this->$method($value);
            }
        }
    }

    // ---------- Getters ----------
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getCode(): string { return $this->code; }

    // ---------- Setters ----------
    public function setId(?int $id): void { $this->id = $id; }
    public function setName(string $name): void { $this->name = $name; }
    public function setCode(string $code): void { $this->code = $code; }
}

?>