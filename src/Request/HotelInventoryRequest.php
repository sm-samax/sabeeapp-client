<?php

namespace SabeeappClient\Request;


use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Uri;
use SabeeappClient\Exception\SabeeappRequestException;
use SabeeappClient\SabeeappClient;

class HotelInventoryRequest extends AbstractRequest
{
    public function __construct(string $api_key, int $hotel_id = null)
    {
        $this->validateRequest($hotel_id);

        $uri = new Uri(SabeeappClient::API_URL . '/hotel/inventory');

        if (!is_null($hotel_id)) {
            $uri = $uri->withQuery('hotel_id=' . $hotel_id);
        }

        parent::__construct('GET', $uri, [
            'Api_Key'     => $api_key,
            'Api_Version' => SabeeappClient::API_VERSION,
            'Accept'      => 'application/json'
        ]);
    }

    protected function validateRequest(mixed $parameters = null): void
    {
        if (is_null($parameters)) {
            return;
        }

        $hotel_id = $parameters;

        if($hotel_id < 1) {
            throw new SabeeappRequestException('$hotel_id must be a positive integer.');
        }
    }
}