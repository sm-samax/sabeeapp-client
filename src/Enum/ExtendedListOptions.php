<?php

namespace SabeeappClient\Enum;

enum ExtendedListOptions: int
{
    case REQUEST_CONTAINS_ARRIVAL_DATE = 0;
    case REQUEST_CONTAINS_PART_OF_RESERVATION = 1;
    case REQUEST_CONTAINS_CREATED_OR_MODIFIED_DATE = 2;
    case REQUEST_BLOCKED_DATES = 3;
}
