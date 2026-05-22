<?php

namespace Domain\Order\Exceptions;

use Exception;

class NoAvailableDriverException extends Exception
{
    public function __construct()
    {
        parent::__construct('No available driver found near the pickup location.');
    }
}
