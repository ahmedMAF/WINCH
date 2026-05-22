<?php

namespace Domain\Driver\Models\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Driver extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'latitude',
        'longitude',
        'is_available',
    ];

    protected $casts = [
        'latitude'     => 'float',
        'longitude'    => 'float',
        'is_available' => 'boolean',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(\Domain\Order\Models\Entities\Order::class);
    }

    public function activeOrders(): HasMany
    {
        return $this->orders()->whereIn('status', ['assigned', 'in_progress']);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    public function scopeWithoutActiveOrder(Builder $query): Builder
    {
        return $query->whereDoesntHave('orders', function (Builder $q) {
            $q->whereIn('status', ['assigned', 'in_progress']);
        });
    }
}
