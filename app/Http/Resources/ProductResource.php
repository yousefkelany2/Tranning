<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'Product ID'         => $this->id,
            'Product Title English'      => $this->title_en,
            'Product Title Arabic'      => $this->title_ar,
            'Product  Image'      => $this->image,
            'Product Active'       => $this->active,
            'Product Default'       => $this->isdefault,
            'Colors' => $this->colors->map(function ($color) {
                return [
                    'Color ID'    => $color->id,
                    'Color Title' => $color->title,
                    'Color Code' => $color->code,
                ];


             }),

        ];
    }
}
