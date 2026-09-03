<?php

use App\Http\Controllers\Admin\Category\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Menu\MenuController;
use App\Http\Controllers\Admin\Salon\FixedTime\FixedTimeController;
use App\Http\Controllers\Admin\Salon\Reserve\ReserveController;
use App\Http\Controllers\Admin\Salon\SalonController;
use App\Http\Controllers\Admin\Salon\Service\ServiceController;
use App\Http\Controllers\Admin\Salon\Staff\StaffController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Data\DataController;
use App\Http\Controllers\Main\Ai\AiController;
use App\Http\Controllers\Main\MainController;
use App\Http\Controllers\Main\Salon\SalonMainController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('v1')->group(function () {

    Route::prefix('/main')->group(function () {
        Route::get('/services' , [MainController::class , 'getServices']);
        Route::get('/menus' , [MainController::class , 'getMenus']);
        Route::get('/salons' , [MainController::class , 'getSalons']);
        Route::get('/salon-archive' , [MainController::class , 'salonArchive']);
        Route::get('/salon/{slug}' , [SalonMainController::class , 'singleSalon']);
        Route::get('/service/reservation/{slug}' , [SalonMainController::class , 'serviceDetail']);
        Route::post('/ai-message' , [AiController::class , 'aiMessage'])
             ->middleware('throttle:ai-chat');
        Route::post('/ai-message-cloud-flair' , [AiController::class , 'aiMessageCloudFlair'])
            ->middleware('throttle:ai-chat');
    });
     Route::prefix('/admin')->middleware(['auth:sanctum', 'role:super_admin'])->group(function () {
         Route::get('/dashboard' , [DashboardController::class , 'analytics']);
         Route::apiResource('services' , CategoryController::class);
         Route::apiResource('menus' , MenuController::class);
         //salon Section
         Route::apiResource('salons' , SalonController::class);
         Route::apiResource('salon-services' , ServiceController::class);
         Route::apiResource('salon-fixed-times' , FixedTimeController::class);
         Route::apiResource('salon-staff' , StaffController::class);

         Route::prefix('reservation')->group(function () {
             Route::get('/dates/{id}' , [ReserveController::class , 'getDates']);
             Route::post('/save-dates/{id}' , [ReserveController::class , 'saveDate']);
             Route::delete('/delete-dates/{id}' , [ReserveController::class , 'deleteReserve']);
         });

         Route::get('/categories' , [ServiceController::class , 'getCategories']);
     });
     Route::prefix('auth')->group(function () {
         Route::post('/google-login' , [GoogleController::class, 'googleRegisterLogin']);
         Route::post('/login', [LoginController::class, 'login'])
             ->middleware('throttle:5,1');
         Route::post('/register', [RegisterController::class, 'register'])
             ->middleware('throttle:5,1');
         Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');
     });

    Route::prefix('/data')->group(function () {
        Route::get('/countries' , [DataController::class , 'countries']);
        Route::get('/states/{id}' , [DataController::class , 'states']);
        Route::get('/cities/{id}' , [DataController::class , 'cities']);
    });
});
