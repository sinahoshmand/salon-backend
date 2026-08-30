<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class GoogleController extends Controller
{
    public  function googleRegisterLogin(Request $request)
    {

        $user = User::where('email' , $request->email)->first();


        if ($user) {

            // اتصال Google به حساب قبلی
            $user->update([
                'google_id' => $request->provider_id,
                'image' => $request->avatar,
            ]);

        } else {

            // ساخت کاربر جدید
            $user = User::create([
                'email' => $request->email,
                'google_id' => $request->provider_id,
                'name' => $request->name,
                'image' => $request->avatar,
            ]);

            if(!empty($request->role)){
                $request->role == "salon" ? $user->assignRole('salon_owner') : $user->assignRole('customer');
            }else{
                $user->assignRole('customer');
            }
        }

        $token = $user->createToken('google-auth')->plainTextToken;

        return response()->json([
           'user' => [
               'id' => $user->id,
               'email' => $user->email,
               'role' => $user->roles->first()->name,
           ],
            'token' => $token
        ] , 200);
    }
}
