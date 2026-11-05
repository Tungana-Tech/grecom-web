<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class Sms
{
    public function send_sms($phone, $message)
    {
        try {

            // Normalise to digits only — strip leading +, spaces, dashes
            $phone = preg_replace('/[^0-9]/', '', $phone);

            $curl = curl_init();

            $payload = [
                "to" => $phone,
                "message" => $message,
                "sender_name" => env('SMS_SENDER', 'Nyuki Tech'),
                "token" => env('SMS_TOKEN')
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

            $decoded = json_decode($response, true);

            if (!empty($decoded['error']) || !empty($decoded['errors'])) {
                $error = $decoded['error'] ?? json_encode($decoded['errors']);
                Log::warning("SMS send failed to {$phone}: {$error}");
                return [
                    'status' => 'failed',
                    'message' => $error,
                    'response' => $decoded
                ];
            }

            $data = [
                'status' => 'success',
                'message' => 'Message sent successfully',
                'response' => $decoded
            ];

        } catch (\Exception $e) {

            Log::error("SMS exception to {$phone}: " . $e->getMessage());

            $data = [
                'status' => 'failed',
                'message' => $e->getMessage(),
                'response' => null
            ];
        }

        return $data;
    }
}
