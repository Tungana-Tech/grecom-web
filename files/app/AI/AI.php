<?php

namespace App\AI;

class AI

{

    public function generate_token()
    {

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://api.grecomrdc.com/api/v1/auth/login',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
  "email": "tysonosore1@gmail.com",
  "password": "100"
}',
  CURLOPT_HTTPHEADER => array(
    'Accept: application/json',
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);

curl_close($curl);

$res = json_decode($response);

$token = $res->token;

return $token;

    }



public function generate_insight($prompt){

$curl = curl_init();

$paylod = json_encode([
  'prompt'=>$prompt
]);

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://api.grecomrdc.com/api/v1/ai-insights/generate',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>$paylod,
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Bearer '.$this->generate_token()
  ),
));

$response = curl_exec($curl);

curl_close($curl);

$response = json_decode($response);

$res = $response;

return $res;

}


}
