<?php

namespace SabeeappClient;

use DateTimeInterface;
use GuzzleHttp\Client;
use Psr\Http\Client\ClientInterface;
use SabeeappClient\Enum\ExtendedListOptions;
use SabeeappClient\Exception\SabeeappRequestException;
use SabeeappClient\Factory\BookingAvailabilityRequestBodyFactory;
use SabeeappClient\Factory\BookingListRequestFactory;
use SabeeappClient\Request\BookingAvailabilityRequest;
use SabeeappClient\Request\HotelInventoryRequest;
use SabeeappClient\Request\RateplanListRequest;
use SabeeappClient\Request\RoomTypeListRequest;
use SabeeappClient\Response\SabeeappResponse;

class SabeeappClient
{
    private string $api_key;
    private ClientInterface $http;
    private BookingAvailabilityRequestBodyFactory $bookingAvailabilityRequestBodyFactory;
    private BookingListRequestFactory $bookingListRequestFactory;

    public function __construct(string $api_key, ClientInterface $http = null)
    {
        $this->api_key = $api_key;
        $this->http = $http ?? new Client();
    }

    public function getHotelInventory(int $hotel_id = null): SabeeappResponse
    {
        $request = new HotelInventoryRequest($this->api_key, $hotel_id);

        $response = $this->http->sendRequest($request);

        return new SabeeappResponse($response);
    }

    public function getRoomTypeList(int $hotel_id): SabeeappResponse
    {
        $request = new RoomTypeListRequest($this->api_key, $hotel_id);

        $response = $this->http->sendRequest($request);

        return new SabeeappResponse($response);
    }

    public function getRateplanList(int $hotel_id): SabeeappResponse
    {
        $request = new RateplanListRequest($this->api_key, $hotel_id);

        $response = $this->http->sendRequest($request);

        return new SabeeappResponse($response);
    }

    /**
     * @param int $hotel_id Sabeeapp hotel id (can be found in the hotel inventory response)
     * @param int $room_type_id Sabeeapp room_type_id (can be found in the room type list response)
     * @param string|int|DateTimeInterface|null $start_date if not set, today is used
     * @param string|int|DateTimeInterface|null $end_date if not set, tomorrow is used
     * @param int $adults number of adults to check. If not set, 1 is used
     * @param array $children_ages array of integers [0, N). If not set, empty array is used
     * @return SabeeappResponse
     * @desc getBookingAvailability
     * @throws \Psr\Http\Client\ClientExceptionInterface in case of network error or custom client error
     * @throws SabeeappRequestException parameters were incorrect
     * @author samu <samuel.meszaros@sabeeapp.com> 2026-Mar-25
     */
    // @formatter:off
    public function getBookingAvailability(
        int $hotel_id,
        int $room_type_id,
        string|int|DateTimeInterface $start_date = null,
        string|int|DateTimeInterface $end_date = null,
        int $adults = 1,
        array $children_ages = []): SabeeappResponse {

        $this->bookingAvailabilityRequestBodyFactory ??= new BookingAvailabilityRequestBodyFactory();

        $bookingAvailabilityRequestBody = $this->bookingAvailabilityRequestBodyFactory->build(
            $hotel_id,
            $room_type_id,
            $start_date ?? date('Y-m-d'),
            $end_date ?? date('Y-m-d', strtotime('tomorrow')),
            $adults,
            $children_ages);
    // @formatter:on

        $request = new BookingAvailabilityRequest($this->api_key, $bookingAvailabilityRequestBody);

        $response = $this->http->sendRequest($request);

        return new SabeeappResponse($response);
    }

    /**
     * @param int $hotel_id Sabeeapp hotel id (can be found in the hotel inventory response)
     * @param string|int|DateTimeInterface|null $start_date ISO8601 date string or timestamp or DateTimeInterface (if not provided, today is used)
     * @param string|int|DateTimeInterface|null $end_date ISO8601 date string or timestamp or DateTimeInterface (if not provided, tomorrow is used)
     * @param ExtendedListOptions $extendedListOption defines how the start_date and end_date are treated
     * @param bool $withServices should the response include services
     * @param bool $withGuestDetails should the response include guest details
     * @param bool $withAllStatus should the response include reservations with all statuses (e.g. cancelled)
     * @param int $page pagination page number (starting from 1, the response will contain the pagination information)
     * @param int $limit pagination limit (minimum 1, maximum 20)
     * @return SabeeappResponse
     * @desc getBookingList
     *
     * Returns a list of bookings for the given hotel.
     *
     * @throws \Psr\Http\Client\ClientExceptionInterface in case of network error or custom client error
     * @throws SabeeappRequestException parameters were incorrect
     * @author samu <samuel.meszaros@sabeeapp.com> 2026-Apr-13
     */
    // @formatter:off
    public function getBookingList(int $hotel_id,
        string|int|DateTimeInterface $start_date = null,
        string|int|DateTimeInterface $end_date = null,
        ExtendedListOptions $extendedListOption = ExtendedListOptions::REQUEST_CONTAINS_ARRIVAL_DATE,
        bool $withServices = false,
        bool $withGuestDetails = false,
        bool $withAllStatus = false,
        int $page = 1,
        int $limit = Constants::BOOKING_LIST_PAGE_LIMIT): SabeeappResponse
    // @formatter:on
    {
        $this->bookingListRequestFactory ??= new BookingListRequestFactory();

        // @formatter:off
        $request = $this->bookingListRequestFactory->build(
            $this->api_key,
            $hotel_id,
            $start_date,
            $end_date,
            $extendedListOption,
            $withServices ? 1 : 0,
            $withGuestDetails ? 1 : 0,
            $withAllStatus ? 1 : 0,
            $page,
            $limit
        );
        // @formatter:on

        $response = $this->http->sendRequest($request);

        return new SabeeappResponse($response);
    }
}