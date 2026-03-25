<?php

namespace SabeeappClient\Request;

use GuzzleHttp\Psr7\Uri;
use SabeeappClient\Exception\SabeeappRequestException;
use SabeeappClient\Request\Body\BookingAvailabilityRequestBody;
use SabeeappClient\SabeeappClient;

class BookingAvailabilityRequest extends AbstractRequest
{
    /**
     * @param string $api_key
     * @param BookingAvailabilityRequestBody $bookingAvailabilityRequestBody
     */
    public function __construct(string $api_key, BookingAvailabilityRequestBody $bookingAvailabilityRequestBody)
    {
        $uri = new Uri(SabeeappClient::API_URL . '/booking/availability');

        $body = json_encode($bookingAvailabilityRequestBody);

        $this->validateRequest($body);

        parent::__construct('POST', $uri, [
            'Api_Key'     => $api_key,
            'Api_Version' => SabeeappClient::API_VERSION,
            'Accept'      => 'application/json'
        ], $body);
    }

    protected function validateRequest(mixed $parameters = null): void
    {
        $body = $parameters;

        if(!json_validate($body)) {
            throw new SabeeappRequestException('Invalid JSON body.');
        }
    }
}