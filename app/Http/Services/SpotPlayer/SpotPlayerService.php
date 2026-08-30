<?php
namespace App\Http\Services\SpotPlayer;


use Illuminate\Support\Facades\Http;

class SpotPlayerService{


    public function getKey($course , $name , $mobile ,  $courseLimits)
    {
        
     
        
         $payload = [
    "course" => $course,
    "name"   => $name,
    "watermark" => [
        "texts" => [
            ["text" => $mobile]
        ]
    ],
 
];

        try {

            $res = Http::withHeaders(['$API' => 'YX7ecxm252ewKNtSndCAt1H++wE2hUA=' , '$LEVEL' => -1])
                ->post('https://panel.spotplayer.ir/license/edit/' , $payload);

            $json = json_decode($res);
            return $json;


        }catch (\Exception $exception){


            return "خطا در برقراری ارتباط";


        }


    }
    
 
 
 public function getKeyMobile(array $course, $name, $mobile, $courseLimits)
{
   
    $limits = [];
    foreach ($course as $c => $value) {
        $limits[$value] = "0-0"; // صفر تا صفر یعنی هیچ ویدیویی در ابتدا باز نیست
    }

    $payload = [
        "course" => $course,
        "name"   => $name,
        "watermark" => [
            "texts" => [
                ["text" => $mobile]
            ]
        ],
        "data" => [
            "limit" => $limits
        ],
        "device" => [
            "p0" => 0,
            "p1" => 1,
            "p2" => 1,
            "p3" => 0,
            "p4" => 1,   
            "p5" => 0,
            "p6" => 0
        ]
    ];

    try {
        $res = Http::withHeaders([
            '$API' => 'YX7ecxm252ewKNtSndCAt1H++wE2hUA=',
            '$LEVEL' => -1
        ])->post('https://panel.spotplayer.ir/license/edit/', $payload);

        $json = json_decode($res);
        return $json;

    } catch (\Exception $exception) {
        return "خطا در برقراری ارتباط";
    }
}   
    
 
    
public function edit($licence_id, $course_key, $limitValue)
{
    
     
    
    try {
       
       
       $res = Http::withHeaders([
        '$API'   => 'YX7ecxm252ewKNtSndCAt1H++wE2hUA=',
        '$LEVEL' => -1
    ])
    ->post("https://panel.spotplayer.ir/license/edit/".$licence_id, [
        "data" => [
            "limit" => [
                $course_key => $limitValue
            ]
        ]
    ]);

        return $res->json();
    } catch (\Exception $exception) {
        \Log::error("Licence edit error: " . $exception->getMessage());
        return "خطا در برقراری ارتباط";
    }
}

}
