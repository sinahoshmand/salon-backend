<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceReserveDate extends Model
{
    protected $guarded =['id'];

    public function service()
    {
        return $this->belongsTo(Service::class)->withDefault(['name' => 'no-data']);
    }

    public function times()
    {
        return $this->hasMany(ServiceReserveTime::class , 'service_reserve_date_id');
    }
}
