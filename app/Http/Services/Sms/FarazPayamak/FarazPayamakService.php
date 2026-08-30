<?php
namespace App\Http\Services\Sms\FarazPayamak;
use SoapClient;
use Illuminate\Support\Facades\Http;

class FarazPayamakService{




    public function requestTermFromStudent($toNumber , $message1 , $message2)
    {

        $client = new SoapClient("http://ippanel.com/class/sms/wsdlservice/server.php?wsdl");
        $user = "09334433353";
        $pass = "Sms@2025";
        $fromNum = "+983000505";
        $toNum = $toNumber;
        $pattern_code = "eqtz3ap5el60h1c";
        $input_data = array("teachername" => $message1 , "fullname" => $message2);
        $client->sendPatternSms($fromNum, $toNum, $user, $pass, $pattern_code, $input_data);

    }



    public function sendEvent(array$toNumber   , $name , $title ,$date , $time)
    {

        $client = new SoapClient("http://ippanel.com/class/sms/wsdlservice/server.php?wsdl");
        $user = "09334433353";
        $pass = "Sms@2025";
        $fromNum = "+983000505";
        $toNum =  $toNumber ;
        $pattern_code = "3hi4yfz1j3ada25";
        $input_data = array("name" => $name , 'title' => $title , 'date' => $date , 'time' => $time );
        $client->sendPatternSms($fromNum, $toNum, $user, $pass, $pattern_code, $input_data);

    }




    public function acceptTermRequest($toNumber   , $message1 , $message2)
    {

        $client = new SoapClient("http://ippanel.com/class/sms/wsdlservice/server.php?wsdl");
        $user = "09334433353";
        $pass = "Sms@2025";
        $fromNum = "+983000505";
        $toNum =  $toNumber ;
        $pattern_code = "3hi4yfz1j3ada25";
        $input_data = array("fullname" => $message1 , "teachername" => $message2);
        $client->sendPatternSms($fromNum, $toNum, $user, $pass, $pattern_code, $input_data);

    }


    public function studentRegister($toNumber   , $message1 , $message2)
    {

        $client = new SoapClient("http://ippanel.com/class/sms/wsdlservice/server.php?wsdl");
        $user = "09334433353";
        $pass = "Sms@2025";
        $fromNum = "+983000505";
        $toNum = array($toNumber);
        $pattern_code = "l6phwilvu22y0e6";
        $input_data = array("fullname" => $message1 , "date" => $message2);
        $client->sendPatternSms($fromNum, $toNum, $user, $pass, $pattern_code, $input_data);

    }


    public function teacherPayment(array$toNumber   , $message1 , $message2)
    {

        $client = new \SoapClient("http://ippanel.com/class/sms/wsdlservice/server.php?wsdl");
        $user = "09334433353";
        $pass = "Sms@2025";
        $fromNum = "+983000505";
        $toNum = $toNumber;
        $pattern_code = "fy5p49cxup3l4ti";
        $input_data = array("fullname" => $message1 , "date" => $message2);
        $client->sendPatternSms($fromNum, $toNum, $user, $pass, $pattern_code, $input_data);

    }


       public function registerStudentFish($toNumber   , $message1 , $message2)
    {

        $client = new \SoapClient("http://ippanel.com/class/sms/wsdlservice/server.php?wsdl");
        $user = "09334433353";
        $pass = "Sms@2025";
        $fromNum = "+983000505";
        $toNum = $toNumber;
        $pattern_code = "a86p8ilx1ayn8pj";
        $input_data = array("fullname" => $message1 , "amount" => $message2);
        $client->sendPatternSms($fromNum, $toNum, $user, $pass, $pattern_code, $input_data);

    }


    public function newTermRegister(array$toNumber   , $message1)
    {

        $client = new \SoapClient("http://ippanel.com/class/sms/wsdlservice/server.php?wsdl");
        $user = "09334433353";
        $pass = "Sms@2025";
        $fromNum = "+983000505";
        $toNum = $toNumber;
        $pattern_code = "1xjlr9z5dgkhy95";
        $input_data = array("term" => $message1);
        $client->sendPatternSms($fromNum, $toNum, $user, $pass, $pattern_code, $input_data);

    }


    public function studentAbcent( $toNumber   , $message1 , $message2)
    {


        try{
            $response = Http::withHeaders(['Api-Key' => 'ayNDeGQOhAFqhwDKmbYeTmcFWbgTGBkhtBPFjrL61pHuxBtmBF'])
            ->post('https://api.iranpayamak.com/ws/v1/sms/pattern', [
                'code' => 'twc8fRLB2D',
                'attributes' => [
                      'name' => $message1 , 
                      'date' => $message2
                    ],
                    'recipient' => $toNumber,
                    'line_number' => 'PRO',
                    'number_format' => 'english',
            ]);
            $json = json_decode($response);
                 return $json;
        }catch(\Exception $e){
            return $e->getMessage();
        }

    }


    public function recoverPasswordCode($toNumber   , $message1)
    {

      try{
            $response = Http::withHeaders(['Api-Key' => 'ayNDeGQOhAFqhwDKmbYeTmcFWbgTGBkhtBPFjrL61pHuxBtmBF'])
            ->post('https://api.iranpayamak.com/ws/v1/sms/pattern', [
                'code' => 'owIpmugtMx',
                'attributes' => [
                      'code' => $message1
                    ],
                    'recipient' => $toNumber,
                    'line_number' => 'PRO',
                    'number_format' => 'english',
            ]);
            $json = json_decode($response);
                 return $json;
        }catch(\Exception $e){
            return $e->getMessage();
        }

    }


    public function ticketNotif(array$toNumber   , $fullname , $date)
    {

        $client = new \SoapClient("http://ippanel.com/class/sms/wsdlservice/server.php?wsdl");
        $user = "09334433353";
        $pass = "Sms@2025";
        $fromNum = "+983000505";
        $toNum = $toNumber;
        $pattern_code = "6wgrmwbxfot8wiy";
        $input_data = array("fullname" => $fullname , 'date' => $date);
        $client->sendPatternSms($fromNum, $toNum, $user, $pass, $pattern_code, $input_data);

    }



    public function studentPayment($toNumber   , $fullname , $course , $amount)
    {
        
          try{
            $response = Http::withHeaders(['Api-Key' => 'ayNDeGQOhAFqhwDKmbYeTmcFWbgTGBkhtBPFjrL61pHuxBtmBF'])
            ->post('https://api.iranpayamak.com/ws/v1/sms/pattern', [
                'code' => 'fI3OyxUsFn',
                'attributes' => [
                      'name' => $fullname
                    ],
                    'recipient' => $toNumber,
                    'line_number' => 'PRO',
                    'number_format' => 'english',
            ]);
            $json = json_decode($response);
                 return $json;
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }


    public function termMessageNotif(array$toNumber   , $message)
    {
        
        
          try{
            $response = Http::withHeaders(['Api-Key' => 'ayNDeGQOhAFqhwDKmbYeTmcFWbgTGBkhtBPFjrL61pHuxBtmBF'])
            ->post('https://api.iranpayamak.com/ws/v1/sms/simple', [
                    'text' => $message ,
                    'recipients' => $toNumber,
                    'line_number' => 'PRO',
                    'number_format' => 'english',
            ]);
            $json = json_decode($response);
                 return $json;
        }catch(\Exception $e){
            return $e->getMessage();
        }

          

    }


    public function StudentNotInClass($toNumber  , $name  ,  $date)
    {

          try{
            $response = Http::withHeaders(['Api-Key' => 'ayNDeGQOhAFqhwDKmbYeTmcFWbgTGBkhtBPFjrL61pHuxBtmBF'])
            ->post('https://api.iranpayamak.com/ws/v1/sms/pattern', [
                'code' => 'twc8fRLB2D',
                'attributes' => [
                      'name' => $name , 
                      'date' => $date
                    ],
                    'recipient' => $toNumber,
                    'line_number' => 'PRO',
                    'number_format' => 'english',
            ]);
            $json = json_decode($response);
                 return $json;
        }catch(\Exception $e){
            return $e->getMessage();
        }

    }


    public function smsAmount()
    {
 
           try{
            $response = Http::withHeaders(['Api-Key' => 'ayNDeGQOhAFqhwDKmbYeTmcFWbgTGBkhtBPFjrL61pHuxBtmBF'])
            ->get('https://api.iranpayamak.com/ws/v1/account/balance');
            $json = json_decode($response);
                return priceformat($json->data->balance_amount);
        }catch(\Exception $e){
            return $e->getMessage();
        }

    }



    public function studentBedehi($toNumber  , $name , $price)
    {
        
           try{
            $response = Http::withHeaders(['Api-Key' => 'ayNDeGQOhAFqhwDKmbYeTmcFWbgTGBkhtBPFjrL61pHuxBtmBF'])
            ->post('https://api.iranpayamak.com/ws/v1/sms/pattern', [
                'code' => 'IIBCRXqS3J',
                'attributes' => [
                      'name' => $name,
                      'price' => $price
                    ],
                    'recipient' => $toNumber,
                    'line_number' => 'PRO',
                    'number_format' => 'english',
            ]);
            $json = json_decode($response);
                 return $json;
        }catch(\Exception $e){
            return $e->getMessage();
        }
        
   

    }
    
    
    
      public function inform($toNumber  , $name)
    {
    
        try{
            $response = Http::withHeaders(['Api-Key' => 'ayNDeGQOhAFqhwDKmbYeTmcFWbgTGBkhtBPFjrL61pHuxBtmBF'])
            ->post('https://api.iranpayamak.com/ws/v1/sms/pattern', [
                'code' => '5v3XLdGOD5',
                'attributes' => [
                      'name' => $name
                    ],
                    'recipient' => $toNumber,
                    'line_number' => 'PRO',
                    'number_format' => 'english',
            ]);
            $json = json_decode($response);
                 return $json;
        }catch(\Exception $e){
            return $e->getMessage();
        }
        
    }


}
