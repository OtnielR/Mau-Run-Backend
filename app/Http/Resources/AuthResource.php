<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->resource["user"]->id,
            "name" => $this->resource["user"]->name,
            "email" => $this->resource['user']->email,
            "role" => $this->resource["user"]->role,
            "gender" => $this->resource["user"]->gender,
            "size" => $this->resource["user"]->size,
            "coupon" => $this->resource["user"]->coupon,
            "token" => $this->resource["token"]
        ];
    }
}
