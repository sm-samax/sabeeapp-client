<?php

namespace SabeeappClient\Request;

use GuzzleHttp\Psr7\Uri;
use SabeeappClient\Constants;
use SabeeappClient\Exception\SabeeappRequestException;
use SabeeappClient\SabeeappClient;

class RoomTypeListRequest extends AbstractRequest
{

    /**
     * @param string $api_key
     * @param int $hotel_id
     */
    public function __construct(string $api_key, int $hotel_id)
    {
        $this->validateRequest($hotel_id);

        $uri = new Uri(Constants::API_URL . '/roomtype/list');
        $uri = $uri->withQuery('hotel_id=' . $hotel_id);

        parent::__construct('GET', $uri, [
            'Api_Key'     => $api_key,
            'Api_Version' => Constants::API_VERSION,
            'Accept'      => 'application/json'
        ]);
    }

    protected function validateRequest(...$parameters): void
    {
        $hotel_id = $parameters[0];

        if ($hotel_id < 1) {
            throw new SabeeappRequestException('$hotel_id must be a positive integer.');
        }
    }
}