<?php

namespace Domain\Order\Models\Entities;

use Domain\Driver\Models\Entities\Driver;
use Domain\Order\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'pickup_latitude',
        'pickup_longitude',
        'destination_latitude',
        'destination_longitude',
        'status',
        'driver_id',
        'assigned_at',
    ];

    protected $casts = [
        'pickup_latitude'       => 'float',
        'pickup_longitude'      => 'float',
        'destination_latitude'  => 'float',
        'destination_longitude' => 'float',
        'status'                => OrderStatus::class,
        'assigned_at'           => 'datetime',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [
            OrderStatus::Pending->value,
            OrderStatus::Assigned->value,
            OrderStatus::InProgress->value,
        ]);
    }

    public function scopeOfStatus(Builder $query, OrderStatus $status): Builder
    {
        return $query->where('status', $status->value);
    }
}
