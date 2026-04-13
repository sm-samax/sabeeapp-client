<?php

namespace SabeeappClient;

use Dotenv\Dotenv;
use PHPUnit\Framework\TestCase;
use SabeeappClient\Exception\SabeeappRequestException;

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

    public function test_hotel_inventory_ok()
    {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getHotelInventory();

        $this->assertTrue($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getData());
        $this->assertEquals(200, $sabeeappResponse->getStatusCode());
    }

    public function test_hotel_inventory_with_hotel_id_ok()
    {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getHotelInventory((int)$_ENV['HOTEL_ID']);

        $this->assertTrue($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getData());
        $this->assertEquals(200, $sabeeappResponse->getStatusCode());
    }

    public function test_hotel_inventory_not_ok()
    {
        $client = new SabeeappClient('invalid-api-key');
        $sabeeappResponse = $client->getHotelInventory();

        $this->assertFalse($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getErrors());
        // unauthorized
        $this->assertEquals(401, $sabeeappResponse->getStatusCode());
    }

    public function test_hotel_inventory_with_hotel_id_not_ok()
    {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getHotelInventory((int)$_ENV['INVALID_HOTEL_ID']);

        $this->assertFalse($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getErrors());
        // syntax was ok, but the request was bad
        $this->assertEquals(422, $sabeeappResponse->getStatusCode());
    }

    public function test_hotel_inventory_with_hotel_id_negative_number()
    {
        $this->expectException(SabeeappRequestException::class);
        $client = new SabeeappClient($this->apiKey);
        // hotel_id must be a positive integer
        $sabeeappResponse = $client->getHotelInventory(-1);
    }

    public function test_room_type_list_ok()
    {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getRoomTypeList((int)$_ENV['HOTEL_ID']);

        $this->assertTrue($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getData());
        $this->assertEquals(200, $sabeeappResponse->getStatusCode());
    }

    public function test_room_type_list_not_ok()
    {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getRoomTypeList((int)$_ENV['INVALID_HOTEL_ID']);

        $this->assertFalse($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getErrors());
        $this->assertEquals(422, $sabeeappResponse->getStatusCode());
    }

    public function test_rateplan_list_ok()
    {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getRateplanList((int)$_ENV['HOTEL_ID']);

        $this->assertTrue($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getData());
        $this->assertEquals(200, $sabeeappResponse->getStatusCode());
    }

    public function test_rateplan_list_not_ok()
    {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getRateplanList((int)$_ENV['INVALID_HOTEL_ID']);

        $this->assertFalse($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getErrors());
        $this->assertEquals(422, $sabeeappResponse->getStatusCode());
    }

    public function test_booking_availability_ok()
    {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getBookingAvailability((int)$_ENV['HOTEL_ID'], (int)$_ENV['ROOM_ID']);

        $this->assertTrue($sabeeappResponse->getSuccess());
        $this->assertNotEmpty($sabeeappResponse->getData());
        $this->assertEquals(200, $sabeeappResponse->getStatusCode());
    }

    /**
     * @return void
     * @desc test_booking_list_ok_with_minimum_parameter_count
     *
     * This test is risky because if no bookings are found, the response will be an error.
     * Thus, the assertion is not very useful.
     */
    public function test_booking_list_ok()
    {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getBookingList((int)$_ENV['HOTEL_ID'], '2025-03-20', '2025-03-27');

        $this->assertNotNull($sabeeappResponse);
    }

    /**
     * @return void
     * @desc test_booking_list_ok_with_minimum_parameter_count
     *
     * This test is risky because if no bookings are found, the response will be an error.
     * Thus, the assertion is not very useful.
     */
    public function test_booking_list_ok_with_minimum_parameter_count()
    {
        $client = new SabeeappClient($this->apiKey);
        $sabeeappResponse = $client->getBookingList((int)$_ENV['HOTEL_ID']);

        $this->assertNotNull($sabeeappResponse);
    }
}
