<?php

namespace SabeeappClient;

use Dotenv\Dotenv;
use PHPUnit\Framework\TestCase;

class SabeeappClientTest extends TestCase
{
    private string $apiKey;

    protected function setUp(): void
    {
        parent::setUp();

        $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
        $dotenv->load();
        $this->apiKey = $_ENV['TEST_API_KEY'];
    }

    public function test_hotel_inventory_ok() {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getHotelInventory();

        $this->assertTrue($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getData());
    }

    public function test_hotel_inventory_with_hotel_id_ok() {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getHotelInventory((int)$_ENV['HOTEL_ID']);

        $this->assertTrue($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getData());
    }

    public function test_hotel_inventory_not_ok() {
        $client = new SabeeappClient('invalid-api-key');
        $sabeeappResponse = $client->getHotelInventory();

        $this->assertFalse($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getErrors());
    }
}
