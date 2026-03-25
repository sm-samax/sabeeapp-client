<?php

namespace SabeeappClient\Utils;

use DateTime;
use PHPUnit\Framework\TestCase;

class DateConverterTest extends TestCase
{
    private DateConverter $dateConverter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dateConverter = new DateConverter();
    }

    public function test_with_date_object()
    {
        $this->assertEquals('2025-10-11', $this->dateConverter->convertToISO8601Date(new DateTime('2025-10-11 11:01:29')));
    }

    public function test_with_timestamp()
    {
        $this->assertEquals('2025-10-11', $this->dateConverter->convertToISO8601Date(strtotime('2025-10-11 11:01:29')));
    }

    public function test_with_string()
    {
        $this->assertEquals('2025-10-11', $this->dateConverter->convertToISO8601Date('2025-10-11 11:01:29'));
    }
}
