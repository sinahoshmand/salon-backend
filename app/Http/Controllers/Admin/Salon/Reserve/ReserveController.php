<?php

namespace App\Http\Controllers\Admin\Salon\Reserve;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Salon\Reserve\Date\ReserveDateCollection;
use App\Http\Resources\Admin\Salon\Reserve\Date\ReserveDateResource;
use App\Models\ServiceReserveDate;
use App\Models\ServiceReserveTime;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

class ReserveController extends Controller
{
    public function getDates(string $id){
        $dates = ServiceReserveDate::latest('date')->where('service_id' , $id)
            ->paginate(20);

        return new ReserveDateCollection($dates);
    }


    public function saveDate(Request $request , string $id)
    {



        $input = $request->validate([
            'selectedDates' => ['required', 'array'],
            'selectedDates.*' => ['required', 'array'],
            'selectedDates.*.*' => ['required', 'date_format:H:i'],
        ]);

        $locale = $request->locale ?? 'en';

        DB::transaction(function () use ($input, $id, $locale) {
            foreach ($input['selectedDates'] as $date => $times) {



                if ($locale === 'fa') {
                    $date = Jalalian::fromFormat('Y/m/d', $date)
                        ->toCarbon()
                        ->format('Y-m-d');


                }

                $resDate = ServiceReserveDate::firstOrcreate(
                    ['service_id' => $id, 'date' => $date] , [
                    'service_id' => $id,
                    'date' => $date,
                ]);

                foreach ($times as $time) {
                    ServiceReserveTime::firstOrcreate(
                        ['service_reserve_date_id' => $resDate->id, 'time' => $time],[
                        'service_reserve_date_id' => $resDate->id,
                        'time' => $time,
                    ]);
                }
            }

            return new ReserveDateResource($resDate);
        });



    }


    public function deleteReserve(Request $request , string $id)
    {
         $reserve = ServiceReserveDate::findOrFail($id);
         $reserve->delete();
        return response()->json([
            'message' => 'data deleted successfully'
        ] , 200);

    }
}
