<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Controls exactly which car fields the API returns */
class CarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'brand' => $this->brand,
            'model' => $this->model,
            'plate_number' => $this->plate_number,
            'type' => $this->type,
            'seats' => $this->seats,
            'transmission' => $this->transmission,
            'daily_rate' => (float) $this->daily_rate,
            'status' => $this->status,
            'image_url' => $this->image ? asset('storage/' . $this->image) : null,
        ];
    }
}