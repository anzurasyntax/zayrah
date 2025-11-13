<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeaturedCategoriesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'description'     => $this->description,
            'image'           => $this->image,
            'is_active'       => (bool) $this->is_active,
            'status'          => $this->status,
            'products_count'  => $this->whenCounted('products'),
            'vendor' => [
                    'id'             => $this->vendor->id,
                    'name'           => $this->vendor->name,
                    'image'          => $this->vendor->image,
                    'status'         => $this->vendor->status,
            ]
        ];
    }
}
