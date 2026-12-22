<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'car' => new CarResource($this->whenLoaded('car')),
            'start_date' => $this->start_date->toDateString(),
            'end_date' => $this->end_date->toDateString(),
            'total_days' => $this->total_days,
            'total_price' => (float) $this->total_price,
            'status' => $this->status,
            'payment' => $this->whenLoaded('payment', fn () => [
                'method' => $this->payment->method,
                'amount' => (float) $this->payment->amount,
                'status' => $this->payment->status,
            ]),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}