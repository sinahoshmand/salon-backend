<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Http\Resources\Data\City\CityCollection;
use App\Http\Resources\Data\Country\CountryCollection;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;

class DataController extends Controller
{
     public function countries()
     {
          $c = Country::select(['name' , 'id' , 'native'])->get();
          return new CountryCollection($c);
     }

    public function states($id){
        $s = State::where('country_id' , $id)->select(['name' , 'id'])->get();
        return new CityCollection($s);
    }


     public function cities($id){
          $s = City::where('state_id' , $id)->select(['name' , 'id'])->get();
          return new CityCollection($s);
     }
}
