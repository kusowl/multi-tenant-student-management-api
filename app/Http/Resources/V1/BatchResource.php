<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BatchResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'image' => $this->image, // Assuming 'image' stores a path and you want a full URL
            'instituteProfileId' => $this->institute_profile_id,
            'code' => $this->code,
            'capacity' => $this->capacity,
            'mode' => $this->mode,
            'status' => $this->status,
            'duration' => $this->duration,
            'startDate' => $this->start_date,
            'endDate' => $this->end_date,
            'currentPrice' => $this->current_price,
        ];
    }
}
