<?php

namespace App\Providers;

use App\Models\City;
use App\Models\Country;
use App\Models\Salon;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Role;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        RateLimiter::for('ai-chat', function (Request $request) {
            return [
                Limit::perDay(50)->by(
                    $request->user()?->id ?? $request->ip()
                ),
            ];
        });


//        Artisan::call('optimize:clear');
//        $author = User::find(1);
//        $review = "Perfect I liked it very much";
//        $salon = Salon::find(6);
//        $salon->review($review, $author, 5);
//        $salon = Salon::with('categories')->find(1);
//        dd($salon->categories);

//        $s = Service::find(6);
//        dd($s->reserveTimes()->get());


    }
}
