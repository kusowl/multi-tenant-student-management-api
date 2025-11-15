<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InstituteProfileResource extends JsonResource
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
            'image' => $this->image,
            'instituteName' => $this->institute_name,
            'registrationNumber' => $this->registration_number,
            'ownerName' => $this->owner_name,
            'phone' => $this->phone,
            'address' => $this->address,
            'establishedYear' => $this->established_year,
            'website' => $this->website,
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
