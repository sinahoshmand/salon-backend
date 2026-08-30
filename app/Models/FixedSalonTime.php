<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FixedSalonTime extends Model
{
     protected $guarded = ['id'];

     public function salon(){
         return $this->belongsTo(Salon::class)->withDefault(['name' => 'no-data']);
     }
}
