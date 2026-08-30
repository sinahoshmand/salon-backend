<?php

namespace App\Http\Resources\Main\Salon\Service;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Morilog\Jalali\Jalalian;

class ServiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $lang = $request->lang ?? "en";
        return [
            'id' => $this->id,
            'category' => $this->category->name,
            'price' => floatval($this->price_usd),
            'image' => $this->getFirstMediaUrl('image'),
            'slug' => $this->slug,
            'name' => $this->name ,
            'dates' => $this->reserveDates->map(function ($date) use ($lang) {
                return [
                   'id' => $date->id,
                   'date' => $lang == "fa" ? Jalalian::forge($date->date)->format('Y-m-d') : $date->date,
                   'times' => $date->times->map(function ($time) {
                       return [
                           'id' => $time->id,
                           'time' => Carbon::parse($time->time)->format('H:i'),
                       ];
                   })
                ];
            })
        ];
    }
}
