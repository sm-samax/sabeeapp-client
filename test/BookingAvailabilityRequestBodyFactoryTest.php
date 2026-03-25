<?php

namespace SabeeappClient\Factory;

use Dotenv\Dotenv;
use PHPUnit\Framework\TestCase;
use SabeeappClient\Exception\SabeeappRequestException;

class BookingAvailabilityRequestBodyFactoryTest extends TestCase
{
    private BookingAvailabilityRequestBodyFactory $bookingAvailabilityRequestBodyFactory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bookingAvailabilityRequestBodyFactory = new BookingAvailabilityRequestBodyFactory();
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
        $dotenv->load();
    }

    public function test_create_booking_availability_request_body()
    {
        // @formatter:off
        $bookingAvailabilityRequestBody = $this->bookingAvailabilityRequestBodyFactory
            ->build(
                (int) $_ENV['HOTEL_ID'],
                (int) $_ENV['ROOM_ID'],
                '2026-03-24',
                '2026-03-25'
            );
        // @formatter:on

        $this->assertEquals(1, count($bookingAvailabilityRequestBody->getRooms()));

        $bookingAvailabilityRoom = $bookingAvailabilityRequestBody->getRooms()[0];
        $this->assertEquals((int)$_ENV['ROOM_ID'], $bookingAvailabilityRoom->getRoomId());
    }

    public function test_create_booking_availability_request_body_invalid_room_id()
    {
        $this->expectException(SabeeappRequestException::class);

        // @formatter:off
        $bookingAvailabilityRequestBody = $this->bookingAvailabilityRequestBodyFactory
            ->build(
                (int) $_ENV['HOTEL_ID'],
                (int) $_ENV['INVALID_ROOM_ID'],
                '2026-03-24',
                '2026-03-25'
            );
        // @formatter:on
    }

    public function test_create_booking_availability_request_body_invalid_adults()
    {
        $this->expectException(SabeeappRequestException::class);

        // @formatter:off
        $bookingAvailabilityRequestBody = $this->bookingAvailabilityRequestBodyFactory
            ->build(
                (int) $_ENV['HOTEL_ID'],
                (int) $_ENV['ROOM_ID'],
                '2026-03-24',
                '2026-03-25',
                -1 // this is invalid
            );
        // @formatter:on
    }

    public function test_create_booking_availability_request_body_invalid_children_ages()
    {
        $this->expectException(SabeeappRequestException::class);

        // @formatter:off
        $bookingAvailabilityRequestBody = $this->bookingAvailabilityRequestBodyFactory
            ->build(
                (int) $_ENV['HOTEL_ID'],
                (int) $_ENV['ROOM_ID'],
                '2026-03-24',
                '2026-03-25',
                2,
                [-1] // this is invalid
            );
        // @formatter:on
    }
}
