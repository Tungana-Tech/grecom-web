<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

define('MONGOBRIDGE_URL',    'https://mongobridge.wirelessplanet.co.ke/api/device/data');
define('MONGOBRIDGE_API_KEY','yQnGUFg0OXglte5S9qsO5TmdCxh4pmqZ');
define('SENSOR_ALERT_HOURS', 5);
define('SENSOR_WARN_HOURS',  2);

class Devices extends Controller
{


public function get_device_status(Request $request){
    try{

         $result = DB::table('devices')
        ->where('device_id', $request->device_id)
        ->first();

        $check = DB::table('device_assignment')
        ->where('device_id', $request->device_id)
        ->where('status', 'Active')
        ->first();

        if($check){

            $data = [
            'status'=>'failed',
            'message'=>'Device is connected to another hive',
            'details'=>$result
        ];

        }else{

        if($result->status=='Active'){
             $data = [
            'status'=>'success',
            'message'=>'Okay to connect',
            'details'=>$result
        ];
        }else{
           $data = [
            'status'=>'failed',
            'message'=>'Device is inactive',
            'details'=>$result
        ];  
        }

        }       

    }catch(\Exception $e){
        $data = [
            'status'=>'failed',
            'message'=>$e->getMessage(),
            'details'=>$result
        ];
    }

    return json_encode($data);
}



    public function view_devices(){
    $title = 'Sensors - Nyuki Tech Digital Platform';

    $devices = DB::table('devices')
    ->leftJoin('device_assignment', function ($join) {
        $join->on('device_assignment.device_id', '=', 'devices.device_id')
             ->where('device_assignment.status', 'Active');
    })
    ->leftJoin('hives', 'hives.id', '=', 'device_assignment.hive_id')
    ->select(
        'devices.*',
        'device_assignment.id as assignment_id',
        'device_assignment.status as assignment_status',
        'hives.name as hive_name',
        'hives.id as hive_id'
    )
    ->orderBy('devices.created', 'desc')
    ->paginate(20);


    return view('dashboard.view-devices',compact('title', 'devices'));
}

public function register_device(){
    $title = 'Register Sensor - Nyuki Tech Digital Platform';
    return view('dashboard.register-device',compact('title'));
}

public function save_device(Request $request){
    try{

        $check = DB::table('devices')->where('device_id', $request->device_id)->first();
        if($check){

             $data = [
            'status'=>'failed',
            'message'=>'Device ID already exists!'
        ]; 

        }else{
          DB::table('devices')
        ->insert([
            'name'=>$request->name,
            'device_id'=>$request->device_id,
            'status'=>$request->status,
            'latitude'=>$request->latitude,
            'longitude'=>$request->longitude
        ]);

        $data = [
            'status'=>'success',
            'message'=>'success'
        ];   
        }

       

    }catch(\Exception $e){
        $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
        ];
    }

    return json_encode($data);
}


public function edit_device(Request $request){
    $title = 'Edit Sensor - Nyuki Tech Digital Platform';
    $device = DB::table('devices')->where('id', $request->id)->first();

    return view('dashboard.edit-device',compact('title', 'device'));
}



public function edit_device_now(Request $request){
    try{

          DB::table('devices')
          ->where('id', $request->id)
        ->update([
            'name'=>$request->name,
            'device_id'=>$request->device_id,
            'status'=>$request->status,
            'latitude'=>$request->latitude,
            'longitude'=>$request->longitude
        ]);

        $data = [
            'status'=>'success',
            'message'=>'Changes saved'
        ];   
       

    }catch(\Exception $e){
        $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
        ];
    }

    return json_encode($data);
}


public function delete_device_now(Request $request){
    try{

          DB::table('devices')
          ->where('id', $request->id)
        ->delete();

        $data = [
            'status'=>'success',
            'message'=>'Sensor deleted'
        ];


    }catch(\Exception $e){
        $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
        ];
    }

    return json_encode($data);
}


// ── Sensor alert check ────────────────────────────────────────────────────

public function get_sensor_alerts(Request $request)
{
    try {
        $device_ids = $request->device_ids ?? [];

        if (empty($device_ids)) {
            return json_encode(['status' => 'success', 'alerts' => []]);
        }

        $readings = $this->fetch_all_latest_readings($device_ids);
        $now      = Carbon::now();
        $alerts   = [];

        foreach ($device_ids as $device_id) {
            $reading = $readings[$device_id] ?? null;

            if ($reading && !empty($reading->timestamp)) {
                try {
                    $last      = Carbon::parse($reading->timestamp);
                    $hours_ago = $last->diffInHours($now);
                    $mins_ago  = $last->diffInMinutes($now);

                    $alerts[$device_id] = [
                        'last_seen'  => $reading->timestamp,
                        'hours_ago'  => $hours_ago,
                        'mins_ago'   => $mins_ago,
                        'alert'      => $hours_ago >= SENSOR_ALERT_HOURS,
                        'warning'    => $hours_ago >= SENSOR_WARN_HOURS && $hours_ago < SENSOR_ALERT_HOURS,
                        'ok'         => $hours_ago < SENSOR_WARN_HOURS,
                        'no_data'    => false,
                    ];
                } catch (\Exception $e) {
                    $alerts[$device_id] = ['no_data' => true, 'alert' => true, 'warning' => false, 'ok' => false];
                }
            } else {
                $alerts[$device_id] = ['no_data' => true, 'alert' => true, 'warning' => false, 'ok' => false];
            }
        }

        return json_encode(['status' => 'success', 'alerts' => $alerts]);

    } catch (\Exception $e) {
        return json_encode(['status' => 'failed', 'message' => $e->getMessage()]);
    }
}

// Fetch latest reading for every device_id in parallel (curl_multi)
private function fetch_all_latest_readings(array $device_ids): array
{
    $mh      = curl_multi_init();
    $handles = [];

    foreach ($device_ids as $device_id) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => MONGOBRIDGE_URL,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => json_encode(['deviceId' => $device_id, 'limit' => 1, 'skip' => 0]),
            CURLOPT_HTTPHEADER     => [
                'X-API-Key: ' . MONGOBRIDGE_API_KEY,
                'Content-Type: application/json',
            ],
        ]);
        curl_multi_add_handle($mh, $ch);
        $handles[$device_id] = $ch;
    }

    $running = null;
    do {
        curl_multi_exec($mh, $running);
        curl_multi_select($mh, 1.0);
    } while ($running > 0);

    $results = [];
    foreach ($handles as $device_id => $ch) {
        $raw = curl_multi_getcontent($ch);
        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);

        if ($raw) {
            $decoded = json_decode($raw);
            if ($decoded && isset($decoded->data) && is_array($decoded->data) && count($decoded->data) > 0) {
                $results[$device_id] = $decoded->data[0];
                continue;
            }
        }
        $results[$device_id] = null;
    }

    curl_multi_close($mh);
    return $results;
}


}
