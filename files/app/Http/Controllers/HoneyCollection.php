<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Str;


use Maatwebsite\Excel\Facades\Excel;

use App\Services\Sms;

use App\Mail\FarmerHoneyCollection;





class HoneyCollection extends Controller
{


public function my_collections(Request $request){
$title = 'My Honey Collection - Nyuki Tech Digital Platform';
$collections = DB::table('honey_collection')
->join('farms', 'farms.id', 'honey_collection.farm_id')
->where('honey_collection.farmer_id', session('user_id'))
->select('honey_collection.*', 'farms.name as farm_name')
->orderBy('honey_collection.created', 'desc');

if ($request->filled('searchq')) {
    $collections->where('honey_collection.batch_id', 'like', '%' . $request->searchq . '%');
}

// From date only
if ($request->filled('from_date')) {
    $collections->whereDate('honey_collection.date_collected', '>=', $request->from_date);
}

// To date only
if ($request->filled('to_date')) {
    $collections->whereDate('honey_collection.date_collected', '<=', $request->to_date);
}

$collections = $collections->get();


return view('dashboard.my-collections', compact('title','collections'));

}



         public function save_honey_collection(Request $request){

try{
$batchId = 'HNY-' . date('Ymd') . '-' . strtoupper(Str::random(4));

if($request->farmer_approved){
    $farmer_approved = 1;
}else{
    $farmer_approved = 0;
}


$farmer_id = DB::table('farm_assignments')->where('active', 1)->where('farm_id', $request->farm_id)->value('farmer_id');

if($farmer_id){
    //farmer details
    $farmer = DB::table('users')->where('id', $farmer_id)->first();

    //farm details 
    $farm = DB::table('farms')->where('id', $request->farm_id)->first();

    DB::table('honey_collection')
->insert([
'date_collected'=>$request->date_collected,
'farm_id'=>$request->farm_id,
'qty'=>$request->qty,
'comment'=>$request->comment,
'batch_id'=> $batchId,
'recorded_by'=>session('user_id'),
'farmer_approved'=>$farmer_approved,
'extraction_method'=>$request->extraction_method,
'equipments_used'=>$request->equipments_used,
'farmer_id'=>$farmer_id
]);


        $message = "Hi {$farmer->name},\n\n" .
            "Honey has been collected from your {$farm->name} farm.\n\n" .
            "Details:\n" .
            "Date: {$request->date_collected}\n" .
            "Quantity: {$request->qty} Kgs\n" .
            "Method: {$request->extraction_method}\n" .
            "Equipment: {$request->equipments_used}\n\n" .
            "Comment: {$request->comment}\n\n" .
            "– Nyuki Digital Platform";

        $channel = get_notification_channel();

        if (in_array($channel, ['sms', 'both']) && !empty($farmer->phone)) {
            $sms = new Sms();
            $sms->send_sms($farmer->phone, $message);
        }

        if (in_array($channel, ['email', 'both'])) {
            $details = ['name' => $farmer->name, 'request' => $request, 'batch_id' => $batchId, 'farm' => $farm];
            Mail::to($farmer->email)->send(new FarmerHoneyCollection($details));
        }


$data = [
'status'=>'success',
'message'=>'Collection recorded'
];

}else{
$data = [
'status'=>'failed',
'message'=>'Farm is not assigned to a farmer'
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

public function new_honey_collection(Request $request){
$title = 'Honey Collection - Nyuki Tech Digital Platform';
$farms = DB::table('farms')->orderBy('name', 'asc')->get();

return view('dashboard.new-honey-collection', compact('title','farms'));

}


public function view_honey_collections(Request $request){
$title = 'Honey Collection - Nyuki Tech Digital Platform';
$collections = DB::table('honey_collection')
->join('farms', 'farms.id', 'honey_collection.farm_id')
->select('honey_collection.*', 'farms.name as farm_name')
->orderBy('honey_collection.created', 'desc');

// Cluster/Cooperative Reps (role 6) only see collections transported to their center
if(session('role') == 6 && session('center_id')){
    $collections->whereIn('honey_collection.id', function($query){
        $query->select('collection_id')
              ->from('transportations')
              ->where('destination_center_id', session('center_id'))
              ->whereNotNull('collection_id');
    });
}

if ($request->filled('searchq')) {
    $collections->where('honey_collection.batch_id', 'like', '%' . $request->searchq . '%');
}

// From date only
if ($request->filled('from_date')) {
    $collections->whereDate('honey_collection.date_collected', '>=', $request->from_date);
}

// To date only
if ($request->filled('to_date')) {
    $collections->whereDate('honey_collection.date_collected', '<=', $request->to_date);
}


$collections = $collections->get();



return view('dashboard.view-honey-collections', compact('title','collections'));

}

public function edit_honey_collection(Request $request){
$title = 'Edit Collection - Nyuki Tech Digital Platform';
$collection = DB::table('honey_collection')->where('id',$request->id)->first();
$farms = DB::table('farms')->orderBy('name', 'asc')->get();
return view('dashboard.edit-honey-collection', compact('title','collection', 'farms'));

}


public function edit_honey_collection_now(Request $request){

    try{

        if($request->farmer_approved){
            $farmer_approved = 1;
        }else{
            $farmer_approved = 0;
        }

         DB::table('honey_collection')
    ->where('id', $request->id)
    ->update([
        'date_collected'=>$request->date_collected,
        'farm_id'=>$request->farm_id,
        'qty'=>$request->qty,
        'comment'=>$request->comment,
        'farmer_approved'=>$farmer_approved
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



public function delete_honey_collection(Request $request){

    try{

         DB::table('honey_collection')
    ->where('id', $request->id)
    ->delete();

    $data = [
        'status'=>'success',
        'message'=>'Honey collection deleted'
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
