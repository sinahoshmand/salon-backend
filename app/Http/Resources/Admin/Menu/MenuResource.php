<?php

namespace App\Http\Resources\Admin\Menu;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuResource extends JsonResource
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
           'name' => $this->getTranslation('name' , $locale ?? "en"),
           'names' => $this->getTranslations('name'),
            'href' => $this->href ?? '#',
            'order' => $this->order,
            'status' => $this->status == 1 ? "active" : "inactive",
            'children' => $this->children->map(function ($child) use ($locale) {
                return [
                    'id' => $child->id,
                    'parent_id' => $child->parent_id,
                    'parent_name' => $child->parent->name,
                    'name' => $child->getTranslation('name' , $locale),
                    'names' => $child->getTranslations('name'),
                    'href' => $child->href ?? '#',
                    'status' => $child->status == 1 ? "active" : "inactive",
                ];
            })
        ];
    }
}
