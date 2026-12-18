<?php
namespace models;

class Card
{
    private ?string $id = null;
    private string $name;
    private string $cost;
    private string $types;
    private ?string $flavortext = null;
    private ?string $textbox = null;
    private string $rarity;
    private ?int $power = null;
    private ?int $toughness = null;
    private ?Extension $extension = null;
    private string $illustrator;
    private string $urlImg;

    //Remplit la carte
    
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
    public function getId(): ?string { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getCost(): string { return $this->cost; }
    public function getTypes(): string { return $this->types; }
    public function getFlavortext(): ?string { return $this->flavortext; }
    public function getTextbox(): ?string { return $this->textbox; }
    public function getRarity(): string { return $this->rarity; }
    public function getPower(): ?int { return $this->power; }
    public function getToughness(): ?int { return $this->toughness; }
    public function getExtension(): ?Extension { return $this->extension; }
    public function getIllustrator(): string { return $this->illustrator; }
    public function getUrlImg(): string { return $this->urlImg; }

    // ---------- Setters ----------
    public function setId(?string $id): void { $this->id = $id; }
    public function setName(string $name): void { $this->name = $name; }
    public function setCost(string $cost): void { $this->cost = $cost; }
    public function setTypes(string $types): void { $this->types = $types; }
    public function setFlavortext(?string $flavortext): void { $this->flavortext = $flavortext; }
    public function setTextbox(?string $textbox): void { $this->textbox = $textbox; }
    public function setRarity(string $rarity): void { $this->rarity = $rarity; }
    public function setPower(?int $power): void { $this->power = $power; }
    public function setToughness(?int $toughness): void { $this->toughness = $toughness; }
    public function setExtension(?Extension $extension): void { $this->extension = $extension; }
    public function setIllustrator(string $illustrator): void { $this->illustrator = $illustrator; }
    public function setUrlImg(string $urlImg): void { $this->urlImg = $urlImg; }
}