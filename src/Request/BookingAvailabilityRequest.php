<?php

namespace SabeeappClient\Request;

use GuzzleHttp\Psr7\Uri;
use SabeeappClient\Constants;
use SabeeappClient\Exception\SabeeappRequestException;
use SabeeappClient\Request\Body\BookingAvailabilityRequestBody;

class BookingAvailabilityRequest extends AbstractRequest
{
    /**
     * @param string $api_key
     * @param BookingAvailabilityRequestBody $bookingAvailabilityRequestBody
     */
    public function __construct(string $api_key, BookingAvailabilityRequestBody $bookingAvailabilityRequestBody)
    {
        $uri = new Uri(Constants::API_URL . '/booking/availability');

        $body = json_encode($bookingAvailabilityRequestBody);

        $this->validateRequest($body);

        parent::__construct('POST', $uri, [
            'Api_Key'     => $api_key,
            'Api_Version' => Constants::API_VERSION,
            'Accept'      => 'application/json'
        ], $body);
    }

    protected function validateRequest(...$parameters): void
    {
        $body = $parameters[0];

        if (!json_validate($body)) {
            throw new SabeeappRequestException('Invalid JSON body.');
        }
    }
}