<?php

namespace SabeeappClient\Request;

use GuzzleHttp\Psr7\Uri;
use SabeeappClient\Constants;
use SabeeappClient\Enum\ExtendedListOptions;
use SabeeappClient\Exception\SabeeappRequestException;

class BookingListRequest extends AbstractRequest
{

    // @formatter:off
    public function __construct(string $api_key, int $hotel_id,
        string $start_date,
        string $end_date,
        ExtendedListOptions $extended_list = ExtendedListOptions::REQUEST_CONTAINS_ARRIVAL_DATE,
        int $services = 0,
        int $guest_details = 0,
        int $all_status = 0,
        int $page = 1,
        int $limit = Constants::BOOKING_LIST_PAGE_LIMIT
    )
        // @formatter:on
    {
        $this->validateRequest(func_get_args());

        $uri = new Uri(Constants::API_URL . '/booking/list');

        $query = 'hotel_id=' . $hotel_id;
        $query .= '&start_date=' . $start_date;
        $query .= '&end_date=' . $end_date;
        $query .= '&extended_list=' . $extended_list->value;
        $query .= '&services=' . $services;
        $query .= '&guest_details=' . $guest_details;
        $query .= '&all_status=' . $all_status;
        $query .= '&page=' . $page;
        $query .= '&limit=' . $limit;
        $uri = $uri->withQuery($query);

        parent::__construct('GET', $uri, [
            'Api_Key'     => $api_key,
            'Api_Version' => Constants::API_VERSION,
            'Accept'      => 'application/json'
        ]);
    }

    protected function validateRequest(...$parameters): void
    {
        $parameters = $parameters[0];
        $hotel_id = $parameters[1];
        $start_date = $parameters[2];
        $end_date = $parameters[3];
        $extended_list = $parameters[4];
        $services = $parameters[5];
        $guest_details = $parameters[6];
        $all_status = $parameters[7];
        $page = $parameters[8];
        $limit = $parameters[9];

        if ($hotel_id < 1) {
            throw new SabeeappRequestException('$hotel_id must be a positive integer.');
        }

        if ($start_date >= $end_date) {
            throw new SabeeappRequestException('$start_date must be before $end_date.');
        }

        if ($page < 0) {
            throw new SabeeappRequestException('$page must be a positive integer.');
        }

        if ($limit < 1) {
            throw new SabeeappRequestException('$limit must be a positive integer.');
        }

        if ($limit > Constants::BOOKING_LIST_PAGE_LIMIT) {
            throw new SabeeappRequestException('$limit must be less than or equal to 20.');
        }

        if (!in_array($extended_list, ExtendedListOptions::cases())) {
            throw new SabeeappRequestException('$extended_list must be one of the ExtendedListOptions.');
        }

        if (!in_array($services, [0, 1])) {
            throw new SabeeappRequestException('$services must be 0 or 1.');
        }

        if (!in_array($guest_details, [0, 1])) {
            throw new SabeeappRequestException('$guest_details must be 0 or 1.');
        }

        if (!in_array($all_status, [0, 1])) {
            throw new SabeeappRequestException('$all_status must be 0 or 1.');
        }

        if (!in_array($guest_details, [0, 1])) {
            throw new SabeeappRequestException('$guest_details must be 0 or 1.');
        }
    }
}