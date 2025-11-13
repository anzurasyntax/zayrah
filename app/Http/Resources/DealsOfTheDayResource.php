<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealsOfTheDayResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'title'              => $this->title,
            'description'        => $this->description,
            'original_price'     => $this->original_price,
            'deal_price'         => $this->deal_price,
            'discount_percentage'=> $this->discount_percentage,
            'deal_date'          => $this->deal_date,
            'start_time'         => $this->start_time,
            'end_time'           => $this->end_time,
            'max_quantity'       => $this->max_quantity,
            'sold_quantity'      => $this->sold_quantity,
            'image'              => $this->image,
            'product' => [
                    'id'              => $this->product->id ?? null,
                    'name'            => $this->product->name,
                    'sku'             => $this->product->sku,
                    'description'     => $this->product->description,
                    'image'           => $this->product->image,
                    'vendor'          => [
                        'id' => $this->product->vendor->id ?? '0',
                        'name' => $this->product->vendor->name ?? 'Zayrah Admin',
                    ],
                'category'     => [
                    'id' => $this->product->category->id ?? null,
                    'name' => $this->product->category->name,
                    'description' => $this->product->category->description,
                ],
                ]
        ];
    }
}
