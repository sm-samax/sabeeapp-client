<?php

namespace SabeeappClient\Utils;

use DateTimeInterface;

class DateConverter
{
    public function convertToISO8601Date(string|int|DateTimeInterface $date): string
    {
        if ($date instanceof DateTimeInterface) {
            return $date->format('Y-m-d');
        }

        if (is_numeric($date)) {
            return date('Y-m-d', $date);
        }

        return date('Y-m-d', strtotime($date));
    }
}