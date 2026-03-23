<?php

namespace SabeeappClient\Response;

use Psr\Http\Message\ResponseInterface;

class SabeeappResponse
{
    private bool $success;
    private mixed $data;
    private mixed $errors;
    private int $statusCode;

    public function __construct(ResponseInterface|string $response)
    {
        $json = is_string($response) ? $response : $response->getBody()->getContents();
        $data = json_decode($json, true);

        $this->success = $data['success'] ?? false;
        $this->data = $data['data'] ?? null;
        $this->errors = $data['errors'] ?? null;
        $this->setStatusCode($response);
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

    function getStatusCode(): int
    {
        return $this->statusCode;
    }

    private function setStatusCode(ResponseInterface|string $response): void
    {
        $this->statusCode = is_string($response) ? 200 : $response->getStatusCode();
        if ($this->statusCode == 200 && (!empty($this->errors) || !$this->success)) {
            $this->statusCode = 422;
        }
    }
}