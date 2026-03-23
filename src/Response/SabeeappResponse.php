<?php

namespace SabeeappClient\Response;

use Psr\Http\Message\ResponseInterface;

class SabeeappResponse
{
    private bool $success;
    private mixed $data;
    private mixed $errors;

    public function __construct(ResponseInterface|string $response)
    {
        $json = is_string($response) ? $response : $response->getBody()->getContents();
        $data = json_decode($json, true);

        $this->success = $data['success'] ?? false;
        $this->data = $data['data'] ?? null;
        $this->errors = $data['errors'] ?? null;
    }

    function getSuccess(): bool
    {
        return $this->success;
    }

    function getData(): mixed
    {
        return $this->data;
    }

    function getErrors(): mixed
    {
        return $this->errors;
    }
}