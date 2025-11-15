<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherProfileResource extends JsonResource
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
            'subject' => $this->subject,
            'experienceYears' => $this->experience_years,
            'qualification' => $this->qualification,
            'bio' => $this->bio,
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
