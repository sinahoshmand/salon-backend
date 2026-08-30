<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
     public  function  register(Request $request)
     {
         $input = $request->validate([
             'name' => 'required|string|max:255',
             'email' => 'required|string|email|max:255|unique:users',
             'password' => 'required|string|min:8|confirmed',
             'role' => 'required|numeric|in:1,2'
         ]);



             $user = User::firstOrCreate(['email' => $input['email']] , [
                 'name' => $input['name'],
                 'email' => $input['email'],
                 'password' => bcrypt($input['password'])
             ]);

             $input['role'] == 1 ? $user->assignRole('salon_owner') : $user->assignRole('customer');

             return response()->json([
                 'email' => $user->email,
                 'message' => 'User created successfully'
             ] , 201);


     }



}
