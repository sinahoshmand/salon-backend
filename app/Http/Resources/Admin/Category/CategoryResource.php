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
        $image = $this->image ??  str_replace('\\' , '/' , $this->image);
        $icon = $this->icon ?? str_replace('\\' , '/' , $this->icon);
        return [
             'id' => $this->id,
             'slug' => $this->slug,
             'slug_input' => $this->slug_input,
             'name' => $this->getTranslation('name' , $locale ?? 'en'),
             'names' => $this->getTranslations('name'),
             'icon' => $icon,
             'image' => $image,
             'image2' => $this->getFirstMediaUrl('image'),
             'status' => $this->status == 1 ? "active" : "inactive"
        ];
    }
}
