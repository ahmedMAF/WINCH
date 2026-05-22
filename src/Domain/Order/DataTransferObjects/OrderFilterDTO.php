<?php

namespace Domain\Order\DataTransferObjects;

use Domain\Order\Enums\OrderStatus;

readonly class OrderFilterDTO
{
    public function __construct(
        public ?OrderStatus $status = null,
        public int $perPage = 15,
    ) {}
}
