<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'product_code' => $this->product_code,
            'name'         => $this->name,
            'category'     => $this->category?->name,
            'unit'         => $this->unit,
            'unit2'        => $this->unit2,
            'stock_all'    => $this->stock_all,

            'image' => $this->image
                ? asset('storage/' . ltrim($this->image, '/'))
                : null,
        ];
    }
}
