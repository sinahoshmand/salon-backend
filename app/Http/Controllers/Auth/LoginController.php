<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $inputs = $request->validate([
           'email' => 'required|string|email',
           'password' => 'required|string',
           'remember' => 'required|numeric|in:0,1',
        ]);

        $user = User::where('email', $inputs['email'])->first();

        if(!$user){
            return response()->json(['error' => 'User not found'], 403);
        }

        $check = Hash::check($inputs['password'], $user->password);

        if(!$check){
            return response()->json(['error' => 'Wrong password'], 403);
        }

        $expiresAt = $request->remember == 1
            ? now()->addDays(10)
            : now()->addHours(6);


        $token = $user->createToken(
            'email-auth',
            ['*'],
            $expiresAt
        )->plainTextToken;


        return response()->json(['user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->roles->first()->name ?? 'role not found',
        ] ,
            'token' =>  $token
        ] , 200);
    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
