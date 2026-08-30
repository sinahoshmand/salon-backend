<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Http\Resources\Main\Menu\MenuCollection;
use App\Http\Resources\Main\Salon\SalonCollection;
use App\Http\Resources\Main\Service\ServiceCollection;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Salon;
use Illuminate\Http\Request;


class MainController extends Controller
{
     public function getServices()
     {
         $services = Category::latest()
             ->select(['id' , 'name' , 'slug' , 'image' , 'icon'])
             ->where('status', 1)->take(15)
             ->withCount('services')
             ->get();

         return new ServiceCollection($services);
     }


    public function getMenus()
    {
        $menus = Menu::oldest('order')
            ->select(['id' , 'name' , 'href'])
            ->where('status', 1)
            ->with('children')
            ->get();
        return new MenuCollection($menus);
    }


    public function getSalons(){

        $salons = Salon::
             select(['id', 'name', 'slug', 'city_id', 'state_id'])
            ->withAvg('reviews', 'rating')
            ->with(['categories', 'state', 'city'])
            ->having('reviews_avg_rating', '>=', 4)
            ->orderByDesc('reviews_avg_rating')
            ->where('status', 1)
            ->take(20)
            ->get();
        return new SalonCollection($salons);

    }

    public function salonArchive(Request $request){

        $q = Salon::
              select(['id','name','slug' , 'address' , 'city_id' , 'state_id'])
            ->withAvg('reviews', 'rating')
            ->where('status', 1);

        if($request->filled('search')){
            $q->where('name' , 'like' , '%'.$request->search.'%');
        }

        if($request->filled('range')){
             $price = explode(',', $request->range);
            if (count($price) === 2) {
                $min = (float) $price[0];
                $max = (float) $price[1];
                $q->whereHas('services', function ($q) use ($min, $max) {
                    $q->whereBetween('price_usd', [$min, $max]);
                });
            }
        }

        if($request->filled('popular')){
              $q->having('reviews_avg_rating', '>=', 4);
        }

        if ($request->filled('sort')){
            $q->latest('created_at');
        }

        if ($request->filled('services')) {
            $items = explode(',', $request->services);
            $q->whereHas('categories', function ($query) use ($items) {
                $query->whereIn('categories.id', $items);
            });
        }

        if ($request->filled('location')) {
            $location = $request->location;
            $q->where(function ($query) use ($location) {
                $query
                    ->whereHas('city', function ($query) use ($location) {
                        $query->where('name', $location);
                    })
                    ->orWhereHas('state', function ($query) use ($location) {
                        $query->where('name', $location);
                    });
            });
        }

        $salons =
            $q->orderByDesc('reviews_avg_rating')
                ->with(['categories' , 'state' , 'city'])
                ->paginate(6);
        return new \App\Http\Resources\Main\Salon\Archive\SalonCollection($salons);

    }



}
