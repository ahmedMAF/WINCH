<?php

namespace Domain\Order\Exceptions;

use Exception;

class OrderNotFoundException extends Exception
{
    public function __construct(int|string $id = '')
    {
        parent::__construct("Order [{$id}] not found.");
    }
}
