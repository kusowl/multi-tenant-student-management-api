<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentProfileResource extends JsonResource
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
            'dob' => $this->dob,
            'gender' => $this->gender,

            'phone' => $this->phone,
            'address' => $this->address,

            'grade' => $this->grade,
            'school' => $this->school,

            'parentName' => $this->parent_name,
            'parentPhone' => $this->parent_phone,

            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
