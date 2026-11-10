<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

use MongoDB\Client;
use MongoDB\BSON\UTCDateTime;


use Illuminate\Support\Facades\Http;






class Hives extends Controller
{

     public function connect_device_to_hive_now(Request $request){

        try{

            DB::table('device_assignment')
            ->insert([
            'hive_id'=>$request->hive_id,
            'device_id'=>$request->device_id,
            'date_assigned'=>date('Y-m-d')
            ]);

            $data = [
                'status'=>'success',
                'message'=>'Device connected'
            ];

        }catch(\Exception $e){
            $data  = [
                'status'=>'failed',
                'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);

    }


       public function connect_device_to_hive(Request $request)
{
$title = 'Connect Device - Nyuki Tech Digital Platform';

$device_id = $request->device_id;
$device = DB::table('devices')->where('device_id', $device_id)->first();
$hives = DB::table('hives')->orderBy('name', 'asc')->get();

return view('dashboard.connect-device-to-hive', compact('title', 'device_id', 'hives', 'device'));
}


        public function disconnect_device_now(Request $request){

        try{

            DB::table('device_assignment')
            ->where('device_id', $request->device_id)
            ->where('hive_id', $request->hive_id)
            ->update([
            'status'=>'Inactive',
            'last_updated'=>date('Y-m-d')
            ]);

            $data = [
                'status'=>'success',
                'message'=>'Device disconnected'
            ];

        }catch(\Exception $e){
            $data  = [
                'status'=>'failed',
                'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);

    }



        public function connect_hive_to_device_now(Request $request){

        try{

            DB::table('device_assignment')
            ->insert([
            'hive_id'=>$request->hive_id,
            'device_id'=>$request->device_id,
            'date_assigned'=>date('Y-m-d')
            ]);

            $data = [
                'status'=>'success',
                'message'=>'Device connected'
            ];

        }catch(\Exception $e){
            $data  = [
                'status'=>'failed',
                'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);

    }




       public function connect_hive_to_device(Request $request)
{
$title = 'Connect Hive - Nyuki Tech Digital Platform';

$hive_id = $request->hive_id;
$hive = DB::table('hives')->where('id', $hive_id)->first();
$devices = DB::table('devices')->orderBy('device_id', 'asc')->get();

return view('dashboard.connect-hive-to-device', compact('title', 'hive_id', 'devices', 'hive'));
}




    public function delete_hive_now(Request $request){

        try{

            DB::table('hives')
            ->where('id', $request->id)
            ->delete();

            $data = [
                'status'=>'success',
                'message'=>'Hive deleted'
            ];

        }catch(\Exception $e){
            $data  = [
                'status'=>'failed',
                'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);

    }


    public function edit_hive_now(Request $request){

        try{

            DB::table('hives')
            ->where('id', $request->id)
            ->update([
                'name'=>$request->name,
                'category'=>$request->category,
                'date_installed'=>$request->date_installed,
                'status'=>$request->status,
                'latitude'=>$request->latitude,
                'longitude'=>$request->longitude
            ]);

            $data = [
                'status'=>'success',
                'message'=>'Changes saved'
            ];

        }catch(\Exception $e){
            $data  = [
                'status'=>'failed',
                'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);

    }



    public function edit_hive(Request $request)
{
$title = 'Edit Hive - Nyuki Tech Digital Platform';

$hive = DB::table('hives')->where('id', $request->id)->first();

return view('dashboard.edit-hive', compact('title', 'hive'));
}




    public function save_hive(Request $request){

        try{

            $hive_id =  DB::table('hives')
            ->insertGetId([
                'name'=>$request->name,
                'category'=>$request->category,
                'date_installed'=>$request->date_installed,
                'status'=>$request->status,
                'latitude'=>$request->latitude,
                'longitude'=>$request->longitude,
                'updated_at'=>date('Y-m-d H:i:s')
            ]);

            //insert to hives assignment table
            DB::table('hive_assignment')
            ->insert([
                'hive_id'=>$hive_id,
                'farm_id'=>$request->farm_id,
                'date_assigned'=>date('Y-m-d'),
                'status'=>'Active'
            ]);

            //device assignment
            if($request->device_id){
              DB::table('device_assignment')
            ->insert([
                'hive_id'=>$hive_id,
                'device_id'=>$request->device_id,
                'date_assigned'=>date('Y-m-d'),
                'status'=>'Active'
            ]);  
            }

            $data = [
                'status'=>'success',
                'message'=>'Hive saved'
            ];

        }catch(\Exception $e){
            $data  = [
                'status'=>'failed',
                'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);

    }



    public function register_hive(Request $request)
{
$title = 'Register Hive - Nyuki Tech Digital Platform';

$farmers = DB::table('users')
->join('farmer_details', 'farmer_details.user_id', '=', 'users.id')
->where('users.role', 1)
->select(
'users.*',
'farmer_details.category',
'farmer_details.farmer_number'
)
->orderBy('users.name', 'asc')
->get();

$farms = DB::table('farms')->orderBy('name', 'asc')->get();

$devices = DB::table('devices')->orderBy('device_id', 'asc')->get();

return view('dashboard.register-hive', compact('title', 'farmers', 'farms', 'devices'));
}


    public function view_hives(Request $request)
{
$title = 'Hives - Nyuki Tech Digital Platform';

$farmers = DB::table('users')
->join('farmer_details', 'farmer_details.user_id', '=', 'users.id')
->where('users.role', 1)
->select(
'users.*',
'farmer_details.category',
'farmer_details.farmer_number'
)
->orderBy('users.name', 'asc')
->get();

$farms = DB::table('farms')->orderBy('name', 'asc')->get();

$hives = DB::table('hives')
->join('hive_assignment', 'hive_assignment.hive_id', 'hives.id')
->join('farms', 'farms.id', 'hive_assignment.farm_id')
->orderBy('hives.name', 'asc')
->select('hives.*', 'farms.name as farm_name', 'farms.city', 'farms.address')
->get();

return view('dashboard.view-hives', compact('title', 'farmers', 'farms', 'hives'));
}




   public function get_farm_hives(Request $request){

    try{

$farm_id = $request->farm_id;


$farm_hives = DB::table('hives')
    ->join('hive_assignment', 'hive_assignment.hive_id', 'hives.id')
    ->join('farms', 'farms.id', '=', 'hive_assignment.farm_id')
    ->leftJoin('device_assignment', function ($join) {
        $join->on('device_assignment.hive_id', '=', 'hives.id')
             ->where('device_assignment.status', 'Active');
    })
    ->leftJoin('devices', 'devices.device_id', '=', 'device_assignment.device_id')
    ->select(
        'hives.*',
        'farms.name as farm_name',
        'farms.city',
        'farms.address',
        'device_assignment.id as assignment_id',
        'devices.name as device_name',
        'devices.device_id as device_id'
    )
    ->when($farm_id !== 'all', function ($query) use ($farm_id) {
        $query->where('hive_assignment.farm_id', $farm_id);
    })
    ->orderBy('hives.name', 'asc')
    ->get();



        $data = [
            'status'=>'success',
            'message'=>'success',
            'farm_hives'=>$farm_hives
        ];

    }catch(\Exception $e){
        $data = [
            'status'=>'failed',
            'message'=>$e->getMessage(),
            'details'=>null
        ];
    }

    return json_encode($data);

}



   public function get_hive_details(Request $request){

    try{

$hive_id = $request->hive_id;

$hive_details = DB::table('hives')
    ->leftJoin('device_assignment', function($join) {
        $join->on('device_assignment.hive_id', '=', 'hives.id')
             ->where('device_assignment.status', 'Active');
    })
    ->where('hives.id', $hive_id)
    ->select('hives.*', 'device_assignment.device_id as device_id')
    ->first();

if($hive_details){
$device_id = $hive_details->device_id;

if($device_id){
$devices = $this->get_device_data_new($device_id, 1, 0);
$devices = json_decode($devices)->data;
$devices = json_encode($devices);

//$device_yearly_trends = $this->get_device_yearly_trends($request, $device_id);
$device_yearly_trends = $this->get_device_yearly_trends_new($device_id, $request, 1000);
$device_yearly_trends = json_decode($device_yearly_trends)->data;
$device_yearly_trends = json_encode($device_yearly_trends);


}else{
    $devices = [];
    $device_yearly_trends = [];
}

}else{
$device_id = null;
$devices = [];
$device_yearly_trends = [];
}
 

        $data = [
            'status'=>'success',
            'message'=>'success',
            'hive_details'=>$hive_details,
            'devices'=>$devices,
            'device_yearly_trends'=>$device_yearly_trends,
            'device_id'=>$device_id
        ];

    }catch(\Exception $e){
        $data = [
            'status'=>'failed',
            'message'=>$e->getMessage(),
        ];
    }

    return json_encode($data);

}







public function get_hive_details_ajax(Request $request){

    try{

$hive_id = $request->hive_id;

$hive_details = DB::table('hives')
    ->leftJoin('device_assignment', function($join) {
        $join->on('device_assignment.hive_id', '=', 'hives.id')
             ->where('device_assignment.status', 'Active');
    })
    ->where('hives.id', $hive_id)
    ->select('hives.*', 'device_assignment.device_id as device_id')
    ->first();

        $data = [
            'status'=>'success',
            'message'=>'success',
            'hive_details'=>$hive_details,
        ];

    }catch(\Exception $e){
        $data = [
            'status'=>'failed',
            'message'=>$e->getMessage(),
        ];
    }

    return json_encode($data);

}



public function get_device_yearly_trends_new($device_id, $request, $limit){

try{


    // Get start_date and end_date from request, default to this month
$end_date = $request->query('end_date')
    ? Carbon::parse($request->query('end_date'))
    : Carbon::now()->endOfMonth();

$start_date = $request->query('start_date')
    ? Carbon::parse($request->query('start_date'))
    : Carbon::now()->startOfMonth();



    $payload = json_encode([
'deviceId'=>$device_id,
'limit'=>$limit,
'start_date'=>$start_date,
'end_date'=>$end_date
]);

    $curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://mongobridge.wirelessplanet.co.ke/api/device/trends',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 15,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>$payload,
  CURLOPT_HTTPHEADER => array(
    'X-API-Key: yQnGUFg0OXglte5S9qsO5TmdCxh4pmqZ',
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);

curl_close($curl);

$response = json_decode($response);

$response = $response->trends;

$data = [
'status'=>'success',
'message'=>'success',
'data'=>$response
];

return json_encode($data);

}catch(\Exception $e){
    $data = [
    'status'=>'failed',
    'message'=>$e->getMessage(),
    'data'=>null
    ];

    return json_encode($data);
}

}



public function get_device_data_new($device_id, $limit, $skip){


$payload = json_encode([
'deviceId'=>$device_id,
'limit'=>$limit,
'skip'=>$skip
]);

try{

    $curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://mongobridge.wirelessplanet.co.ke/api/device/data',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 15,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>$payload,
  CURLOPT_HTTPHEADER => array(
    'X-API-Key: yQnGUFg0OXglte5S9qsO5TmdCxh4pmqZ',
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);

curl_close($curl);

$response = json_decode($response);

    $data = [
    'status'=>'success',
    'message'=>'success',
    'data'=>$response->data
    ];

    return json_encode($data);


}catch(\Exception $e){

    $data = [
    'status'=>'failed',
    'message'=>$e->getMessage(),
    'data'=>null
    ];

    return json_encode($data);

}


}






public function get_device_yearly_trends_ajax(Request $request){

try{

    $device_id = $request->device_id;
    $start_date = $request->start_date;
    $end_date = $request->end_date;


    $payload = json_encode([
'deviceId'=>$device_id,
'limit'=>1000,
'start_date'=>$start_date,
'end_date'=>$end_date
]);

    $curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://mongobridge.wirelessplanet.co.ke/api/device/trends',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 15,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>$payload,
  CURLOPT_HTTPHEADER => array(
    'X-API-Key: yQnGUFg0OXglte5S9qsO5TmdCxh4pmqZ',
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);

curl_close($curl);

$response = json_decode($response);

$response = $response->trends;

$data = [
'status'=>'success',
'message'=>'success',
'data'=>$response
];

return json_encode($data);

}catch(\Exception $e){
    $data = [
    'status'=>'failed',
    'message'=>$e->getMessage(),
    'data'=>null
    ];

    return json_encode($data);
}

}




}
