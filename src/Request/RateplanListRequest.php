<?php

namespace SabeeappClient\Request;

use GuzzleHttp\Psr7\Uri;
use SabeeappClient\Exception\SabeeappRequestException;
use SabeeappClient\SabeeappClient;

class RateplanListRequest extends AbstractRequest
{

    public function __construct(string $api_key, int $hotel_id)
    {
        $this->validateRequest($hotel_id);

        $uri = new Uri(SabeeappClient::API_URL . '/rateplan/list');
        $uri = $uri->withQuery('hotel_id=' . $hotel_id);

        parent::__construct('GET', $uri, [
            'Api_Key'     => $api_key,
            'Api_Version' => SabeeappClient::API_VERSION,
            'Accept'      => 'application/json'
        ]);
    }

    protected function validateRequest(mixed $parameters = null): void
    {
        $hotel_id = $parameters;

        if($hotel_id < 1) {
            throw new SabeeappRequestException('$hotel_id must be a positive integer.');
        }
    }
}