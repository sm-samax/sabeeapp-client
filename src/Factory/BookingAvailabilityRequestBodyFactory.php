<?php

namespace SabeeappClient\Factory;

use DateTimeInterface;
use SabeeappClient\Request\Body\BookingAvailabilityGuestCount;
use SabeeappClient\Request\Body\BookingAvailabilityRequestBody;
use SabeeappClient\Request\Body\BookingAvailabilityRooms;
use SabeeappClient\Utils\DateConverter;

class BookingAvailabilityRequestBodyFactory
{
    private DateConverter $dateConverter;

    public function __construct()
    {
        $this->dateConverter = new DateConverter();
    }

    /**
     * @param int $hotel_id
     * @param int $room_id
     * @param string|int|DateTimeInterface $start_date
     * @param string|int|DateTimeInterface $end_date
     * @param int $adults
     * @param array $children_ages
     * @return BookingAvailabilityRequestBody
     */
    // @formatter:off
    public function build(
        int $hotel_id,
        int $room_id,
        string|int|DateTimeInterface $start_date,
        string|int|DateTimeInterface $end_date,
        int $adults = 1,
        array $children_ages = []) : BookingAvailabilityRequestBody {
    // @formatter:on

        $guestCount = new BookingAvailabilityGuestCount($adults, $children_ages);
        $rooms = new BookingAvailabilityRooms($room_id, $guestCount);
        $start_date = $this->dateConverter->convertToISO8601Date($start_date);
        $end_date = $this->dateConverter->convertToISO8601Date($end_date);

        return new BookingAvailabilityRequestBody($hotel_id, $start_date, $end_date, [$rooms]);
    }


}