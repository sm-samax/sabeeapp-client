<?php

namespace SabeeappClient\Request;

use GuzzleHttp\Psr7\Request;
use SabeeappClient\Exception\SabeeappRequestException;

abstract class AbstractRequest extends Request
{
    /**
     * @param mixed|null $parameters
     * @return void
     * @desc validateRequest
     * @throws SabeeappRequestException
     */
    protected abstract function validateRequest(mixed $parameters = null) : void;
}