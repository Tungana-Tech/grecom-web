<?php

if (!function_exists('check_sms_balance')) {

    function check_sms_balance()
    {
        try {

            $token = env('SMS_TOKEN');

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => "https://api.mcollecte.com/messages/balance/{$token}",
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

if (!function_exists('get_notification_channel')) {

    function get_notification_channel()
    {
        return \DB::table('payment_settings')->value('notification_channel') ?? 'both';
    }

}

if (!function_exists('notify_contact')) {

    /**
     * Send a notification to a contact via SMS, email, or both — based on
     * what contact details are available and the system channel setting.
     *
     * - Phone only  → SMS
     * - Email only  → Email
     * - Both        → whichever the channel setting says
     * - Neither     → insert an alert notification for the first admin
     */
    function notify_contact(?string $email, ?string $phone, $mailable, string $sms_message, string $name = '')
    {
        $has_email = !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL);
        $has_phone = !empty($phone);

        if (!$has_email && !$has_phone) {
            $admin = \DB::table('users')->where('role', 0)->first();
            if ($admin) {
                \DB::table('notifications')->insert([
                    'user_id' => $admin->id,
                    'title'   => 'Notification Failed',
                    'message' => 'Could not deliver notification' . ($name ? " for {$name}" : '') . ': no valid email or phone on record.',
                    'created' => now(),
                    'seen'    => 0,
                ]);
            }
            return;
        }

        $channel = get_notification_channel();

        $use_sms   = $has_phone && (!$has_email || in_array($channel, ['sms', 'both']));
        $use_email = $has_email && (!$has_phone || in_array($channel, ['email', 'both']));

        if ($use_sms && $sms_message) {
            (new \App\Services\Sms())->send_sms($phone, $sms_message);
        }

        if ($use_email && $mailable) {
            \Illuminate\Support\Facades\Mail::to($email)->send($mailable);
        }
    }

}
