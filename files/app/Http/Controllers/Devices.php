<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;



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
    $title = 'Devices - Nyuki Tech Digital Platform';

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
    $title = 'Register Device - Nyuki Tech Digital Platform';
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
            'status'=>$request->status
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
    $title = 'Edit Device - Nyuki Tech Digital Platform';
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
            'status'=>$request->status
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
            'message'=>'Device deleted'
        ];   
       

    }catch(\Exception $e){
        $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
        ];
    }

    return json_encode($data);
}



}
