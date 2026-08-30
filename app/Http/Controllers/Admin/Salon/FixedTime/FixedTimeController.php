<?php

namespace App\Http\Controllers\Admin\Salon\FixedTime;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Salon\FixedTime\FixedTimeCollection;
use App\Http\Resources\Admin\Salon\FixedTime\FixedTimeResource;
use App\Models\FixedSalonTime;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FixedTimeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $id = $request->id;
         $time = FixedSalonTime::where('salon_id' , $id)->paginate(15);
         return new FixedTimeCollection($time);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $inputs = $request->validate([
            'reservationTime' => ['required', 'date_format:H:i'],
            'salon_id' => 'required|integer|exists:salons,id',
        ]);

        $inputs['time'] = $request->input('reservationTime');

        $time = FixedSalonTime::create($inputs);
        return new FixedTimeResource($time);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $inputs = $request->validate([
            'reservationTime' => ['required', 'date_format:H:i'],

        ]);


        $time = FixedSalonTime::findOrFail($id);

        $inputs['time'] = $request->input('reservationTime');
        $time->update($inputs);
        return new FixedTimeResource($time);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $time = FixedSalonTime::findOrFail($id);
        $time->delete();
        return response()->json([
            'message' => 'Time deleted successfully'
        ] , 200);
    }
}
