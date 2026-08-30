<?php

namespace App\Http\Resources\Admin\Salon\Reserve\Date;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Morilog\Jalali\Jalalian;

class ReserveDateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->lang ?? "en";
        return [
            'id' => $this->id,
            'service' => $this->service->name,
            'service_id' => $this->service_id,
            'date' => $locale === 'fa'
                ? Jalalian::forge($this->date)->format('Y/m/d')
                : $this->date,
            'times' => $this->times->map(function ($time) {
                return [
                   'id' => $time->id,
                    'time' => Carbon::parse($time->time)->format('H:i'),
                   'status' => $this->status == 1 ? 'active' : 'reserved',
                ] ;
            }),
            'status' => $this->status == 1 ? 'active' : 'reserved',
        ];
    }
}
