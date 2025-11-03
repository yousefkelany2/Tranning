<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AllUserRoleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'User ID' => $this->id,
            'User Name' => $this->name,
            'User Email' => $this->email,
            'User Role' => $this->getRoleNames(),
        ];
    }
}
