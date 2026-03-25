<?php

namespace SabeeappClient\Request\Body;

use SabeeappClient\Exception\SabeeappRequestException;
use JsonSerializable;

class BookingAvailabilityGuestCount implements JsonSerializable
{
    /**
     * @var int (positive) number of adults
     */
    private int $adults;

    /**
     * @var array integer (positive or 0) array of children ages
     */
    private array $children_ages;

    public function __construct(int $adults, array $children_ages)
    {
        if ($adults < 1) {
            throw new SabeeappRequestException('$adults must be a positive integer.');
        }

        foreach ($children_ages as $child_age) {
            if ($child_age < 0) {
                throw new SabeeappRequestException('$children_ages must be an array of positive integers.');
            }
        }

        $this->adults = $adults;
        $this->children_ages = $children_ages;
    }

    public function getAdults(): int
    {
        return $this->adults;
    }

    public function getChildrenAges(): array
    {
        return $this->children_ages;
    }

    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }
}