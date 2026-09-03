<?php

namespace App\Http\Resources\Admin\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->lang;

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'slug_input' => $this->slug_input,
            'name' => $this->getTranslation('name' , $locale ?? 'en'),
            'names' => $this->getTranslations('name'),
            'icon' => $this->getFirstMediaUrl('icon'),
            'image' => $this->getFirstMediaUrl('image'),
            'status' => $this->status == 1 ? "active" : "inactive"
        ];
    }
}
