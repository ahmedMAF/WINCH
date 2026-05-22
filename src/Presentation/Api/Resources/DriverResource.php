<?php

namespace Presentation\Api\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'phone'        => $this->phone,
            'latitude'     => $this->latitude,
            'longitude'    => $this->longitude,
            'is_available' => $this->is_available,
        ];
    }
}
