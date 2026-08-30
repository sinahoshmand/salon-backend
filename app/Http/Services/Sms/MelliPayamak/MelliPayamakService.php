<?php
namespace App\Http\Services\Sms\MelliPayamak;
use Melipayamak;

class MelliPayamakService{


    public function sendSms($toNumber , $smsTxt){
        try{
            $sms = \Melipayamak::sms();
            $to = $toNumber;
            $from = '50002710044451';
            $text = $smsTxt;
            $response = $sms->send($to,$from,$text);
            $json = json_decode($response);
            return $json->Value;
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }


    public function sendSmsWithPattern($toNumber , $bodyId , $txt1 , $txt2 , $txt3){
        try{
            ini_set("soap.wsdl_cache_enabled","0");
            $sms = new \SoapClient("https://api.payamak-panel.com/post/send.asmx?wsdl",array("encoding"=>"UTF-8"));
            $data = array(
                "username"=>"989301744451",
                "password"=>"59A26",
                "text"=>array($txt1,$txt2,$txt3),
                "to"=> $toNumber,
                "bodyId"=>$bodyId);
            $send_Result = $sms->SendByBaseNumber($data)->SendByBaseNumberResult;
            return $send_Result;
        }catch(\Exception $e){
            return $e->getMessage();
        }

    }
}
