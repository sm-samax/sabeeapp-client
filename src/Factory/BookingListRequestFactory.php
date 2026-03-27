<?php

namespace SabeeappClient\Factory;

use DateTimeInterface;
use SabeeappClient\Constants;
use SabeeappClient\Enum\ExtendedListOptions;
use SabeeappClient\Request\BookingListRequest;
use SabeeappClient\Utils\DateConverter;

class BookingListRequestFactory
{
    private DateConverter $dateConverter;

    public function __construct()
    {
        $this->dateConverter = new DateConverter();
    }

    // @formatter:off
    public function build(string $api_key, int $hotel_id,
        string|int|DateTimeInterface $start_date = null,
        string|int|DateTimeInterface $end_date = null,
        ExtendedListOptions $extended_list = ExtendedListOptions::REQUEST_CONTAINS_ARRIVAL_DATE,
        int $services = 0,
        int $guest_details = 0,
        int $all_status = 0,
        int $page = 1,
        int $limit = Constants::BOOKING_LIST_PAGE_LIMIT) : BookingListRequest {
    // formatter:on

        $start_date = !empty($start_date) ? $this->dateConverter->convertToISO8601Date($start_date) : date('Y-m-d');
        $end_date = !empty($end_date) ? $this->dateConverter->convertToISO8601Date($end_date) : date('Y-m-d', strtotime($start_date . ' +1 day'));
        return new BookingListRequest($api_key, $hotel_id, $start_date, $end_date, $extended_list, $services, $guest_details, $all_status, $page, $limit);
    }
}