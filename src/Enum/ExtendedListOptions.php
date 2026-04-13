<?php

namespace SabeeappClient\Enum;


/**
 * @see Under the Request header at https://connect.sabeeapp.com/#cb7983ab-63b1-4b21-9782-b9aef7eb856f
 */
enum ExtendedListOptions: int
{
    /**
     * Reservation start date is between the start_date and end_date
     * of BookingListRequest
     */
    case REQUEST_CONTAINS_ARRIVAL_DATE = 0;

    /**
     * The start_date and end_date contains any part of the reservation
     */
    case REQUEST_CONTAINS_PART_OF_RESERVATION = 1;

    /**
     * Reservation created or modified date is between the start_date and end_date
     * of BookingListRequest
     */
    case REQUEST_CONTAINS_CREATED_OR_MODIFIED_DATE = 2;

    /**
     * The returned reservations will be blocked dates not true bookings.
     * The rules are like at REQUEST_CONTAINS_PART_OF_RESERVATION
     */
    case REQUEST_BLOCKED_DATES = 3;
}
