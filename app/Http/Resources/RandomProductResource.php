<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RandomProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'sku'         => $this->sku,
            'description' => $this->description,
            'image'       => $this->image,
            'price'       => $this->price,
            'stock'       => $this->stock,
            'status'      => $this->status,
            'category' => [
                'id'          => $this->category->id ?? null,
                'name'        => $this->category->name ?? null,
                'description' => $this->category->description ?? null,
                'image'       => $this->category->image ?? null,
            ],
            'vendor' => [
                'id'           => $this->vendor->id ?? '0',
                'name'         => $this->vendor->name ?? 'Zayrah Admin',
                'image'        => $this->vendor->image ?? '',
            ],
        ];
    }
}
