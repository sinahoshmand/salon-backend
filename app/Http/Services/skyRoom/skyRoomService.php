<?php

namespace App\Http\Services\skyRoom;



use Illuminate\Support\Facades\Http;

class skyRoomService
{

    public function createRoom($name , $title , int$usersCount , int$limit )
    {
        try{


            $response = Http::post('https://www.skyroom.online/skyroom/api/apikey-28007103-1-a5cba7a4d6cfd12060e799521cdb4dff', [
                "action" => "createRoom" ,
                "params" => [
                    "name" => $name,
                    "title"=> $title,
                    "guest_login"=> false,
                    "op_login_first"=> true,
                    "max_users"=> $usersCount,
                    'session_duration' => $limit
                ]
            ]);

            $json = json_decode($response);
                 return $json;

        }catch(\Exception $e){
            return $e->getMessage();
        }

    }

    public function showRooms()
    {
        try{

            $response = Http::post('https://www.skyroom.online/skyroom/api/apikey-28007103-1-a5cba7a4d6cfd12060e799521cdb4dff', [
                "action" => "getRooms" ,
            ]);

            $json = json_decode($response);

            if ($json->ok !== true){
                echo $json->error_message;
            }else{
               return $json->result;

            }


        }catch(\Exception $e){
            return $e->getMessage();
        }

    }


    public function createUser($username , $fname , $lname)
    {

        try{

            $response = Http::post('https://www.skyroom.online/skyroom/api/apikey-28007103-1-a5cba7a4d6cfd12060e799521cdb4dff', [
                'action' => 'createUser' ,
                'params' => [
                    "username" => $username,
                    'fname' =>  $fname ,
                    'last_name' => $lname,
                    "password"=> "12345",
                    "nickname"=> $fname.' '.$lname,
                    'time_limit' => 1800  ,
                    "status"=> 1,
                    "is_public"=> true
                ]

            ]);

            $json = json_decode($response);
                return $json;

        }catch(\Exception $e){
            return $e->getMessage();
        }

    }



    public function loginUserDirect(int$room_id , int$user_id , $nickname , $access)
    {

        try{

            $response = Http::post('https://www.skyroom.online/skyroom/api/apikey-28007103-1-a5cba7a4d6cfd12060e799521cdb4dff', [
                "action" => "createLoginUrl" ,
                "params" => [
                    "room_id" => $room_id,
                    "user_id"=> $user_id,
                    "nickname"=> $nickname,
                    "access"=> $access,
                    "concurrent"=> 1,
                    'ttl' => 1800
                ]
            ]);

            $json = json_decode($response);
            return $json;

        }catch(\Exception $e){
            return $e->getMessage();
        }


    }


    public function getRoomUrl($room_id)
    {

        try{
            $response = Http::post('https://www.skyroom.online/skyroom/api/apikey-28007103-1-a5cba7a4d6cfd12060e799521cdb4dff', [
                'action' => 'getRoomUrl' ,
                'params' => [
                    'room_id' => $room_id
                ]

            ]);

            $json = json_decode($response);
              return $json;

        }catch(\Exception $e){
            return $e->getMessage();
        }


    }


    public function addUserToRoom(int$user_id , int$room_id , int$access)
    {

        try{
            $response = Http::post('https://www.skyroom.online/skyroom/api/apikey-28007103-1-a5cba7a4d6cfd12060e799521cdb4dff', [
                "action" => "addUserRooms",
                "params" => [
                    "user_id" => $user_id,
                    "rooms" => [
                        //access 1 => user || access2 => ارائه کننده || access 3 => operator
                        [ "room_id"=> $room_id,
                            "access" => $access ]
                    ]
                ]
            ]);

            $json = json_decode($response);
            return $json;

        }catch(\Exception $e){
            return $e->getMessage();
        }





    }


}
