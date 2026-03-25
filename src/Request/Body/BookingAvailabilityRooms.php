<?php

namespace SabeeappClient\Request\Body;

use JsonSerializable;
use SabeeappClient\Exception\SabeeappRequestException;

class BookingAvailabilityRooms implements JsonSerializable
{
    private int $room_id;
    private BookingAvailabilityGuestCount $guest_count;

    public function __construct(int $room_id, BookingAvailabilityGuestCount $guest_count)
    {
        if($room_id < 1) {
            throw new SabeeappRequestException('$room_id must be a positive integer.');
        }

        $this->room_id = $room_id;
        $this->guest_count = $guest_count;
    }

    public function getRoomId(): int
    {
        return $this->room_id;
    }

    public function getGuestCount(): BookingAvailabilityGuestCount
    {
        return $this->guest_count;
    }

    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }
}