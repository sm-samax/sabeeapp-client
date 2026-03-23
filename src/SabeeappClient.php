<?php

namespace SabeeappClient;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Reqest;
use Psr\Http\Client\ClientInterface;
use SabeeappClient\Request\HotelInventoryRequest;
use SabeeappClient\Response\SabeeappResponse;

class SabeeappClient
{

    public const string API_URL = 'https://api.sabeeapp.com/connect';

    public const string API_VERSION = '1';
    private string $api_key;

    private ClientInterface $http;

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
}