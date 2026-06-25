<?php

if (!function_exists('check_sms_balance')) {

    function check_sms_balance()
    {
        try {

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => 'https://api.mcollecte.com/messages/balance/7827-2798-9051-4823',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json'
                ],
            ]);

            $response = curl_exec($curl);
            curl_close($curl);

            $res = json_decode($response, true);

            $data = [
                'status' => 'success',
                'response' => $res
            ];
        } catch (\Exception $e) {
            $data = [
                'status' => 'failed',
                'message' => $e->getMessage()
            ];
        }

        return $data;
    }

}
