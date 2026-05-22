<?php

namespace Domain\Order\Models\Scopes;

use Domain\Order\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ActiveOrderScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $builder->whereIn('status', [
            OrderStatus::Pending->value,
            OrderStatus::Assigned->value,
            OrderStatus::InProgress->value,
        ]);
    }
}
