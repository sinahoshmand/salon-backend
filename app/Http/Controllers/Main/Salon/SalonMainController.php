<?php

namespace App\Http\Controllers\Main\Salon;

use App\Http\Controllers\Controller;
use App\Http\Resources\Main\Salon\Service\ServiceResource;
use App\Http\Resources\Main\Salon\SingleSalon\SalonResource;
use App\Models\Salon;
use App\Models\Service;
use Illuminate\Http\Request;

class SalonMainController extends Controller
{
    public  function singleSalon($slug)
    {

         $salon = Salon::where('slug',$slug)
              ->with(['services' , 'categories' , 'reviews' => function ($query) {
                  $query->latest()->take(10);
              },
                  'reviews.author',])
              ->firstOrFail();
           return new SalonResource($salon);
    }


    public function serviceDetail(string $slug){
         $service = Service::where('slug',$slug)->firstOrFail();
         return new ServiceResource($service);
    }
}
