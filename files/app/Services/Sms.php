<?php

namespace App\Services;

class Sms
{


    public function send_sms($phone, $message)
    {
        try {

            $curl = curl_init();

            $payload = [
                "to" => $phone,
                "message" => $message,
                "sender_name" => "Nyuki Tech",
                "token" => "7827-2798-9051-4823"
            ];

            curl_setopt_array($curl, [
                CURLOPT_URL => 'https://api.mcollecte.com/messages/send',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Accept: application/json'
                ],
            ]);

            $response = curl_exec($curl);

            if ($response === false) {
                throw new \Exception(curl_error($curl));
            }

            curl_close($curl);

            $data = [
                'status' => 'success',
                'message' => 'Message sent successfully',
                'response' => json_decode($response, true)
            ];

        } catch (\Exception $e) {

            $data = [
                'status' => 'failed',
                'message' => $e->getMessage(),
                'response' => null
            ];
        }

        return $data;
    }
}
