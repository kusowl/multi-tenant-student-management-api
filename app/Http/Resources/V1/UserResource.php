<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'email' => $this->email,
            'isVerified' => (bool) $this->is_verified,
            'hasRole' => $this->roles->isNotEmpty(),
            'roles' => $this->when(
                $this->roles->isNotEmpty(),
                fn () => $this->roles->pluck('name')),
        ];
    }
}
