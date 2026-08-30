<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
     public function analytics()
     {
         return response()->json(['message' => 'Hello world']);
     }
}
