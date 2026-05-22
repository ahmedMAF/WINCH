<?php

namespace Domain\Driver\Exceptions;

use Exception;

class DriverNotFoundException extends Exception
{
    public function __construct(int|string $id = '')
    {
        parent::__construct("Driver [{$id}] not found.");
    }
}
