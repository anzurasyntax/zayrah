<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewArrivalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'sku'              => $this->sku,
            'description'      => $this->description,
            'image'            => $this->image,
            'price'            => $this->price,
            'stock'            => $this->stock,
            'status'           => $this->status,
            'vendor' =>  [
                    'id'              => $this->vendor->id ?? '0',
                    'name'            => $this->vendor->name ?? 'Admin',
                    'image'           => $this->vendor->image ?? null,
                    'description'     => $this->vendor->description ?? '',
                ],
            'category' =>  [
                    'id'               => $this->category->id,
                    'name'             => $this->category->name,
                    'description'      => $this->category->description,
                    'image'            => $this->category->image,
                ],
        ];
    }
}
