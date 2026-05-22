<?php

namespace Presentation\Api\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'customer_name'         => $this->customer_name,
            'pickup'                => [
                'latitude'  => $this->pickup_latitude,
                'longitude' => $this->pickup_longitude,
            ],
            'destination'           => [
                'latitude'  => $this->destination_latitude,
                'longitude' => $this->destination_longitude,
            ],
            'status'                => $this->status->value,
            'status_label'          => $this->status->label(),
            'assigned_at'           => $this->assigned_at?->toIso8601String(),
            'driver'                => $this->whenLoaded('driver', fn () => new DriverResource($this->driver)),
            'created_at'            => $this->created_at->toIso8601String(),
        ];
    }
}
