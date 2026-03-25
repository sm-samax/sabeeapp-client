<?php

namespace SabeeappClient\Request\Body;



use JsonSerializable;

class BookingAvailabilityRequestBody implements JsonSerializable
{
    private int $hotel_id;
    private string $start_date;
    private string $end_date;

    /**
     * @var array of BookingAvailabilityRooms
     */
    private array $rooms;

    public function __construct(int $hotel_id, string $checkin_date, string $checkout_date, array $rooms)
    {
        $this->hotel_id = $hotel_id;
        $this->start_date = $checkin_date;
        $this->end_date = $checkout_date;
        $this->rooms = $rooms;
    }

    public function getHotelId(): int
    {
        return $this->hotel_id;
    }

    public function getStartDate(): string
    {
        return $this->start_date;
    }

    public function getEndDate(): string
    {
        return $this->end_date;
    }

    public function getRooms(): array
    {
        return $this->rooms;
    }

    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }
}