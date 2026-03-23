<?php

namespace SabeeappClient;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Uri;
use Psr\Http\Client\ClientInterface;
use SabeeappClient\Response\SabeeappResponse;

class SabeeappClient
{

    public const string API_URL = 'https://api.sabeeapp.com/connect';

    private const string API_VERSION = '1';
    private string $api_key;

    private ClientInterface $http;

    public function __construct(string $api_key, ClientInterface $http = null)
    {
        $this->api_key = $api_key;
        $this->http = $http ?? new Client();
    }

    public function getHotelInventory(int $hotel_id = null): SabeeappResponse
    {
        $uri = new Uri(self::API_URL . '/hotel/inventory');
        if (!is_null($hotel_id)) {
            $uri = $uri->withQuery('hotel_id=' . $hotel_id);
        }

        $request = new Request('GET', $uri, [
            'Api_Key'     => $this->api_key,
            'Api_Version' => self::API_VERSION,
            'Accept'      => 'application/json'
        ]);

        $response = $this->http->sendRequest($request);

        return new SabeeappResponse($response);
    }
}