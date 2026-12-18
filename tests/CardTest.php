<?php

use config\Config;
use config\ConfigMode;
use models\Card;
use PHPUnit\Framework\TestCase;
use services\CardService;

final class CardTest extends TestCase
{
    private CardService $cardService;

    // Est executé avant chaque test
    protected function setUp(): void
    {
        //Met le mode Config sur TEST
        Config::setMode(ConfigMode::TESTMODE);
        //Instancie un CardDAO ou un CardService dans un attribut de la class pour l'utiliser dans les fonctions de tests
        $this->cardService = new CardService();
    }
    // Est executé après chaque test
    protected function tearDown(): void
    {
        //Remet le mode de config à dev
        Config::setMode(ConfigMode::DEBUGMODE);
    }

    public function testGetAllCards(): void {
        // Vérifie qu'on à bien le bon nombre attendu
        $cards = $this->cardService->getAllCards();
        $this->assertCount(3, $cards);
        $this->assertInstanceOf(Card::class, $cards[0]);
    }

    public function testGetOneCardByID(): void {
        // Récup une carte à un ID donné et vérifie qu'on a bien les bonnes infos dans la carte récupéré
        $card = $this->cardService->getCardByID('01a20cfd-dc7e-7fdd-abf4-0d7cf4a422c8');
        $this->assertEquals('Foudre', $card->getName());
        $this->assertEquals('{R}', $card->getCost());
        $this->assertEquals('Commune', $card->getRarity());
        $this->assertNull($card->getPower());
    }
    public function testGetNonExistentID(): void {
        // Récup une carte à un ID donné mais qui n'existe pas en BD et vérifie qu'on a bien une exception ou une liste vide
        $this->expectException(Exception::class);
        $this->cardService->getCardByID('id-qui-n-existe-pas');
    }
}