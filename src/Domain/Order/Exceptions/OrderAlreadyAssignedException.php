<?php

namespace Domain\Order\Exceptions;

use Exception;

class OrderAlreadyAssignedException extends Exception
{
    public function __construct()
    {
        parent::__construct('This order has already been assigned to a driver.');
    }
}
