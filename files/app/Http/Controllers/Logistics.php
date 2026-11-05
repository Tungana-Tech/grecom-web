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

use App\Mail\FarmerHoneyTransportation;
use App\Mail\FarmerHoneyTestResult;


use App\Exports\LogisticsExport;




class Logistics extends Controller
{

    public function export_logistics(Request $request)
{
return Excel::download(
new LogisticsExport($request->searchq),
'logistics.xlsx'
);
}


    public function transporter_logistics(Request $request){
$title = 'Transporter Logistics - Nyuki Tech Digital Platform';
$transporter = DB::table('transporters')->where('id', $request->id)->first();

$logistics = DB::table('transportations')
    ->leftJoin('farms', 'farms.id', '=', 'transportations.source_farm_id')
    ->leftJoin('transporters', 'transporters.id', '=', 'transportations.transporter_id')
    ->leftJoin('centers as source_center', 'source_center.id', '=', 'transportations.source_center_id')
    ->leftJoin('centers as destination_center', 'destination_center.id', '=', 'transportations.destination_center_id')
    ->orderBy('transportations.created', 'desc')
    ->select(
        'transportations.*',
        'farms.name as farm_name',
        'transporters.name as transporter_name',
        'source_center.name as source_center_name',
        'destination_center.name as destination_center_name'
    )
    ->where('transportations.transporter_id', $request->id)
    ->get();

return view('dashboard.transporter-logistics', compact('title', 'transporter', 'logistics'));

}




    public function logistics(Request $request){
$title = ' Logistics - Nyuki Tech Digital Platform';

$logistics = DB::table('transportations')
    ->leftJoin('farms', 'farms.id', '=', 'transportations.source_farm_id')
    ->leftJoin('transporters', 'transporters.id', '=', 'transportations.transporter_id')
    ->leftJoin('centers as source_center', 'source_center.id', '=', 'transportations.source_center_id')
    ->leftJoin('centers as destination_center', 'destination_center.id', '=', 'transportations.destination_center_id')
    ->orderBy('transportations.created', 'desc')
    ->select(
        'transportations.*',
        'farms.name as farm_name',
        'transporters.name as transporter_name',
        'source_center.name as source_center_name',
        'destination_center.name as destination_center_name'
    );

if ($request->filled('searchq')) {
    $logistics->where('transportations.reference_number', 'like', '%' . $request->searchq . '%');
}

// From date only
if ($request->filled('from_date')) {
    $logistics->whereDate('transportations.dispatch_date', '>=', $request->from_date);
}

// To date only
if ($request->filled('to_date')) {
    $logistics->whereDate('transportations.dispatch_date', '<=', $request->to_date);
}

$logistics = $logistics->get();

return view('dashboard.logistics', compact('title','logistics'));

}




                       public function quality_tests(Request $request){
$title = 'Quality Tests - Nyuki Tech Digital Platform';

$tests = DB::table('honey_tests')
->join('transportations', 'transportations.id', 'honey_tests.transportation_id')
->join('honey_collection', 'honey_collection.id', 'honey_tests.collection_id')
->select('honey_tests.*', 'transportations.reference_number as transportation_reference_number', 'transportations.id as transportation_id', 'honey_collection.batch_id as collection_batch_id', 'honey_collection.id as collection_id' );


if ($request->filled('searchq')) {
    $tests->where('honey_tests.reference_number', 'like', '%' . $request->searchq . '%');
}

// From date only
if ($request->filled('from_date')) {
    $tests->whereDate('honey_tests.date_tested', '>=', $request->from_date);
}

// To date only
if ($request->filled('to_date')) {
    $tests->whereDate('honey_tests.date_tested', '<=', $request->to_date);
}

$tests = $tests->orderBy('created', 'desc')
->get();

return view('dashboard.quality-tests', compact('title', 'tests' ));

}



    public function edit_honey_test_now(Request $request){

    try{

        DB::table('honey_tests')->where('id', $request->id)
        ->update([
            'date_tested'=>$request->date_tested,
            'transportation_id'=>$request->transportation_id,
            'qty'=>$request->qty,
            'moisture'=>$request->moisture,
            'ph'=>$request->ph,
            'hmf'=>$request->hmf,
            'enzymatic_activity'=>$request->enzymatic_activity,
            'sugar_profile'=>$request->sugar_profile,
            'microbiological_tests'=>$request->microbiological_tests,
            'residue_analysis'=>$request->residue_analysis,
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




                   public function edit_honey_test(Request $request){
$title = 'Edit Test - Nyuki Tech Digital Platform';

$test = DB::table('honey_tests')->where('id', $request->id)->first();
$transportation_id = $test->transportation_id;
$collection_id = DB::table('transportations')->where('id', $transportation_id)->value('collection_id');

$transportations = DB::table('transportations')
    ->leftJoin('farms', 'farms.id', '=', 'transportations.source_farm_id')
    ->leftJoin('transporters', 'transporters.id', '=', 'transportations.transporter_id')
    ->leftJoin('centers as source_center', 'source_center.id', '=', 'transportations.source_center_id')
    ->leftJoin('centers as destination_center', 'destination_center.id', '=', 'transportations.destination_center_id')
    ->where('transportations.collection_id', $collection_id)
    ->orderBy('transportations.created', 'desc')
    ->select(
        'transportations.*',
        'farms.name as farm_name',
        'transporters.name as transporter_name',
        'source_center.name as source_center_name',
        'destination_center.name as destination_center_name'
    )
    ->get();

return view('dashboard.edit-honey-test', compact('title', 'test', 'transportations','collection_id' ));

}




    public function delete_honey_test(Request $request){

    try{

        DB::table('honey_tests')->where('id', $request->id)->delete();

    $data = [
        'status'=>'success',
        'message'=>'Test deleted'
    ];

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }

    return json_encode($data);

}




                   public function view_honey_test(Request $request){
$title = 'Honey Test - Nyuki Tech Digital Platform';

$test = DB::table('honey_tests')->where('id', $request->id)->first();

return view('dashboard.view-honey-test', compact('title', 'test' ));

}




                public function collection_honey_tests(Request $request){
$title = 'Honey Tests - Nyuki Tech Digital Platform';

$tests = DB::table('honey_tests')
->where('honey_tests.collection_id', $request->collection_id)
->join('transportations', 'transportations.id', 'honey_tests.transportation_id')
->select('honey_tests.*', 'transportations.reference_number as transportation_reference_number', 'transportations.id as transportation_id' )
->orderBy('created', 'desc')
->get();

$collection_id = $request->collection_id;

$old = (array) $tests->first();
$new = (array) $tests->last();


$ignore = [
    'id',
    'collection_id',
    'created',
    'transportation_id',
    'reference_number',
    'recorded_by'
];

$changes = [];

foreach ($new as $field => $newValue) {
    if (in_array($field, $ignore)) {
        continue;
    }

    $oldValue = $old[$field] ?? null;

    
        $changes[$field] = [
            'old' => $oldValue,
            'new' => $newValue,
        ];
    
}



return view('dashboard.collection-honey-tests', compact('title', 'tests', 'changes', 'collection_id' ));

}





    public function save_honey_test(Request $request){

    try{

        $check = DB::table('honey_tests')->where('test_stage', $request->test_stage)->where('collection_id', $request->collection_id)->first();

        if($check){

              $data = [
        'status'=>'failed',
        'message'=>'Test already exists!',
        'collection_id'=>$request->collection_id
    ];

        }else{

            $reference_number = 'TEST-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            $farmer_id = DB::table('honey_collection')->where('id', $request->collection_id)->value('farmer_id');
            $farmer = DB::table('users')->where('id', $farmer_id)->first();

            $destination_center_id = DB::table('transportations')->where('id', $request->transportation_id)->value('destination_center_id');

            $destination_name = DB::table('centers')->where('id', $destination_center_id)->value('name');


    DB::table('honey_tests')
    ->insert([
    'reference_number'=>$reference_number,
    'date_tested'=>$request->date_tested,
    'transportation_id'=>$request->transportation_id,
    'qty'=>$request->qty,
    'moisture'=>$request->moisture,
    'ph'=>$request->ph,
    'status'=>$request->status,
    'recorded_by'=>session('user_id'),
    'hmf'=>$request->hmf,
    'enzymatic_activity'=>$request->enzymatic_activity,
    'sugar_profile'=>$request->sugar_profile,
    'microbiological_tests'=>$request->microbiological_tests,
    'residue_analysis'=>$request->residue_analysis,
    'test_stage'=>$request->test_stage,
    'collection_id'=>$request->collection_id
    ]);

    //check if its Test 2 and status is Pass and record payment 
    if($request->test_stage=='Test 2' && $request->status=='Pass' ){
        $payment_settings = DB::table('payment_settings')->first();
        $currency = $payment_settings->currency;
        $farmer_price_per_kg = $payment_settings->farmer_price_per_kg;

        $amount = $farmer_price_per_kg  * $request->qty;

        $farmer_id = DB::table('honey_collection')->where('id', $request->collection_id)->value('farmer_id');

         DB::table('payments')->insert([
        'collection_id' => $request->collection_id,
        'farmer_id' => $farmer_id,
        'amount' => $amount,
        'status' => 'pending'
    ]);
    }



        $message = "Hi {$farmer->name},\n\n" .
            "Your {$request->test_stage} honey test result for {$request->date_tested} is: {$request->status}\n" .
            "Test Center: {$destination_name}";

        $channel = get_notification_channel();

        if (in_array($channel, ['sms', 'both']) && !empty($farmer->phone)) {
            $sms = new Sms();
            $sms->send_sms($farmer->phone, $message);
        }

        if (in_array($channel, ['email', 'both'])) {
            $details = ['name' => $farmer->name, 'request' => $request, 'reference_number' => $reference_number, 'test_center' => $destination_name];
            Mail::to($farmer->email)->send(new FarmerHoneyTestResult($details));
        }
    

    $data = [
        'status'=>'success',
        'message'=>'Test saved',
        'collection_id'=>$request->collection_id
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




                public function new_honey_test(Request $request){
$title = 'New Test - Nyuki Tech Digital Platform';
$collection_id = $request->collection_id;

$transportations = DB::table('transportations')
    ->leftJoin('farms', 'farms.id', '=', 'transportations.source_farm_id')
    ->leftJoin('transporters', 'transporters.id', '=', 'transportations.transporter_id')
    ->leftJoin('centers as source_center', 'source_center.id', '=', 'transportations.source_center_id')
    ->leftJoin('centers as destination_center', 'destination_center.id', '=', 'transportations.destination_center_id')
    ->where('transportations.collection_id', $request->collection_id)
    ->orderBy('transportations.created', 'desc')
    ->select(
        'transportations.*',
        'farms.name as farm_name',
        'transporters.name as transporter_name',
        'source_center.name as source_center_name',
        'destination_center.name as destination_center_name'
    )
    ->get();

$collection_batch_id = DB::table('honey_collection')->where('id', $collection_id)->value('batch_id');

return view('dashboard.new-honey-test', compact('title', 'transportations', 'collection_id', 'collection_batch_id'));

}



	public function confirm_delivery(Request $request){

    try{

    DB::table('transportations')
    ->where('id', $request->transportation_id)
    ->update([
    	'qty_received'=>$request->qty_received,
    	'date_received'=>$request->date_received,
    	'comment'=>$request->comment,
    	'status'=>'Received',
    	'last_updated'=>now()
    ]);

    $data = [
        'status'=>'success',
        'message'=>'Delivery confirmed',
        'transportation_id'=>$request->transportation_id
    ];

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}




			public function view_transportation(Request $request){
$title = 'View Transportation - Nyuki Tech Digital Platform';

$transportation = DB::table('transportations')
    ->leftJoin('farms', 'farms.id', '=', 'transportations.source_farm_id')
    ->leftJoin('transporters', 'transporters.id', '=', 'transportations.transporter_id')
    ->leftJoin('centers as source_center', 'source_center.id', '=', 'transportations.source_center_id')
    ->leftJoin('centers as destination_center', 'destination_center.id', '=', 'transportations.destination_center_id')
    ->where('transportations.id', $request->id)
    ->orderBy('transportations.created', 'desc')
    ->select(
        'transportations.*',
        'farms.name as farm_name',
        'transporters.name as transporter_name',
        'transporters.vehicle_registration_number as vehicle_registration_number',
        'transporters.phone as driver_phone',
        'source_center.name as source_center_name',
        'destination_center.name as destination_center_name'
    )
    ->first();


return view('dashboard.view-transportation', compact('title', 'transportation' ));

}



	public function delete_honey_transportation(Request $request){

    try{

    $collection_id = DB::table('transportations')->where('id', $request->id)->value('collection_id');

      DB::table('transportations')
      ->where('id', $request->id)
      ->delete();

    $data = [
        'status'=>'success',
        'message'=>'Transportation deleted',
        'collection_id'=>$collection_id
    ];

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}




	public function edit_honey_transportation_now(Request $request){

    try{
    
      DB::table('transportations')
      ->where('id', $request->id)
      ->update([
      'dispatch_date'=> $request->dispatch_date,
      'source_type' => $request->source_type,
      'destination_center_id'=>$request->destination_center_id,
      'transporter_id'=>$request->transporter_id,
      'qty_sent'=>$request->qty_sent,
      'status'=>$request->status
      ]);

       if($request->source_center_id){
      	DB::table('transportations')
      	->where('id', $request->id)
      	->update([
      	'source_center_id'=>$request->source_center_id
      	]);
      }

    $data = [
        'status'=>'success',
        'message'=>'Changes saved',
        'collection_id'=>$request->collection_id
    ];

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}





			public function edit_honey_transportation(Request $request){
$title = 'Edit Honey Transportation - Nyuki Tech Digital Platform';

$transportation  = DB::table('transportations')->where('id', $request->id)->first();

$collection_id = $transportation->collection_id;

$collection = DB::table('honey_collection')->where('id', $collection_id)->first();

$centers = DB::table('centers')
->orderBy('name', 'asc')
->get();

$transporters = DB::table('transporters')
->orderBy('name', 'asc')
->get();


return view('dashboard.edit-honey-transportation', compact('title', 'transportation', 'centers', 'transporters', 'collection' ));

}




		public function view_honey_collection_logistics(Request $request){
$title = 'Honey Collection Logistics - Nyuki Tech Digital Platform';

$collection = DB::table('honey_collection')->where('id', $request->collection_id)->first();
$collection_id = $request->collection_id;
$logistics = DB::table('transportations')
    ->leftJoin('farms', 'farms.id', '=', 'transportations.source_farm_id')
    ->leftJoin('transporters', 'transporters.id', '=', 'transportations.transporter_id')
    ->leftJoin('centers as source_center', 'source_center.id', '=', 'transportations.source_center_id')
    ->leftJoin('centers as destination_center', 'destination_center.id', '=', 'transportations.destination_center_id')
    ->where('transportations.collection_id', $request->collection_id)
    ->orderBy('transportations.created', 'desc')
    ->select(
        'transportations.*',
        'farms.name as farm_name',
        'transporters.name as transporter_name',
        'source_center.name as source_center_name',
        'destination_center.name as destination_center_name'
    )
    ->get();



return view('dashboard.view-honey-collection-logistics', compact('title', 'collection', 'logistics', 'collection_id' ));

}



		public function save_transportation(Request $request){

    try{
    	$reference_number = 'TR-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $farmer_id = DB::table('honey_collection')->where('id', $request->collection_id)->value('farmer_id');

        $farmer = DB::table('users')->where('id', $farmer_id)->first();
        $transporter = DB::table('transporters')->where('id', $request->transporter_id)->first();
        //get source and destination names
        $destination_name = DB::table('centers')->where('id', $request->destination_center_id)->value('name');

        if($request->source_type=='Farm'){
        $source_name = DB::table('farms')->where('id', $request->source_farm_id)->value('name');
        }else{
    $source_name = DB::table('centers')->where('id', $request->source_center_id)->value('name');
        }

      $transportation_id = DB::table('transportations')
      ->insertGetId([
      'reference_number'=> $reference_number,
      'dispatch_date'=> $request->dispatch_date,
      'source_type' => $request->source_type,
      'destination_center_id'=>$request->destination_center_id,
      'transporter_id'=>$request->transporter_id,
      'collection_id'=>$request->collection_id,
      'qty_sent'=>$request->qty_sent,
      'collection_batch_id'=>$request->collection_batch_id,
      'source_farm_id'=>$request->source_farm_id,
      'status'=>$request->status
      ]);

       if($request->source_center_id){
      	DB::table('transportations')
      	->where('id', $transportation_id)
      	->update([
      	'source_center_id'=>$request->source_center_id
      	]);
      }


        $message = "Hi {$farmer->name},\n\n" .
            "Your honey has been transported from {$source_name} to {$destination_name}.\n" .
            "Reference#: {$reference_number}\n" .
            "Dispatch Date: {$request->dispatch_date}\n" .
            "Quantity Sent: {$request->qty_sent} Kgs\n" .
            "Status: {$request->status}";

        DB::table('notifications')->insert([
            'user_id' => $farmer_id,
            'message' => $message,
            'created' => now(),
            'title' => __('Honey Transported')
        ]);

        $channel = get_notification_channel();

        if (in_array($channel, ['sms', 'both']) && !empty($farmer->phone)) {
            $sms = new Sms();
            $sms->send_sms($farmer->phone, $message);
        }

        if (in_array($channel, ['email', 'both'])) {
            $details = ['name' => $farmer->name, 'request' => $request, 'reference_number' => $reference_number, 'source_name' => $source_name, 'destination_name' => $destination_name];
            Mail::to($farmer->email)->send(new FarmerHoneyTransportation($details));
        }




    $data = [
        'status'=>'success',
        'message'=>'Transportation saved',
        'collection_id'=>$request->collection_id,
        'transportation_id'=>$transportation_id
    ];

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}



	public function delete_center(Request $request){

    try{
      DB::table('centers')
      ->where('id', $request->id)
      ->delete();

    $data = [
        'status'=>'success',
        'message'=>'Center deleted'
    ];

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}



	public function edit_center_now(Request $request){

    try{
      DB::table('centers')
      ->where('id', $request->id)
      ->update([
      	'name'=>$request->name,
      	'city'=>$request->city,
      	'address'=>$request->address,
      	'center_type'=>$request->center_type,
        'province_id'=>$request->province_id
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



			public function edit_center(Request $request){
$title = 'Edi Center - Nyuki Tech Digital Platform';
$center = DB::table('centers')->where('id', $request->id)->first();

$provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

return view('dashboard.edit-center', compact('title', 'center', 'provinces' ));

}



		public function view_centers(Request $request){
$title = 'Centers - Nyuki Tech Digital Platform';
$centers = DB::table('centers')
->leftJoin('provinces', 'provinces.id', 'centers.province_id')
->leftJoin('cities', 'cities.id', 'centers.city')
->select('centers.*', 'provinces.name as province_name', 'cities.name as city')
->orderBy('centers.created', 'desc');


if ($request->filled('searchq')) {
    $centers->where('centers.name', 'like', '%' . $request->searchq . '%');
}

// From date only
if ($request->filled('from_date')) {
    $centers->whereDate('centers.created', '>=', $request->from_date);
}

// To date only
if ($request->filled('to_date')) {
    $centers->whereDate('centers.created', '<=', $request->to_date);
}


$centers = $centers->get();

return view('dashboard.view-centers', compact('title', 'centers' ));

}



public function save_center(Request $request){

    try{
      DB::table('centers')
      ->insert([
      	'name'=>$request->name,
      	'city'=>$request->city,
      	'address'=>$request->address,
      	'center_type'=>$request->center_type,
        'province_id'=>$request->province_id
      ]); 

    $data = [
        'status'=>'success',
        'message'=>'Transporter registered successfully'
    ];

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}





	public function new_center(Request $request){
$title = 'New Center - Nyuki Tech Digital Platform';
$provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

return view('dashboard.new-center', compact('title', 'provinces'));

}



	public function honey_collection_logistics(Request $request){
$title = 'Honey Collection Logistics - Nyuki Tech Digital Platform';
$collection = DB::table('honey_collection')->where('id', $request->collection_id)->first();

$centers = DB::table('centers')
->orderBy('name', 'asc')
->get();

$transporters = DB::table('transporters')
->orderBy('name', 'asc')
->get();

return view('dashboard.honey-collection-logistics', compact('title', 'collection', 'centers', 'transporters'));

}


	public function delete_transporter_now(Request $request){

    try{
      DB::table('transporters')
      ->where('id', $request->id)
      ->delete();

    $data = [
        'status'=>'success',
        'message'=>'Transporter deleted'
    ];

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}






public function edit_transporter_now(Request $request){

    try{
      DB::table('transporters')
      ->where('id', $request->id)
      ->update([
      	'name'=>$request->name,
      	'national_id'=>$request->national_id,
      	'email'=>$request->email,
      	'phone'=>$request->phone,
      	'vehicle_registration_number'=>$request->vehicle_registration_number,
      	'vehicle_type'=>$request->vehicle_type,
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



	public function edit_transporter(Request $request){
$title = 'Edit Transporter - Nyuki Tech Digital Platform';
$transporter = DB::table('transporters')->where('id', $request->id)->first();

return view('dashboard.edit-transporter', compact('title', 'transporter' ));

}





	public function view_transporters(Request $request){
$title = 'Transporters - Nyuki Tech Digital Platform';
$transporters = DB::table('transporters')
->orderBy('created', 'desc');

if ($request->filled('searchq')) {
    $transporters->where('name', 'like', '%' . $request->searchq . '%');
}

// From date only
if ($request->filled('from_date')) {
    $transporters->whereDate('created', '>=', $request->from_date);
}

// To date only
if ($request->filled('to_date')) {
    $transporters->whereDate('created', '<=', $request->to_date);
}

$transporters = $transporters->get();


return view('dashboard.view-transporters', compact('title', 'transporters' ));

}

public function new_transporter(Request $request){
$title = 'New Transporter - Nyuki Tech Digital Platform';

return view('dashboard.new-transporter', compact('title'));

}


public function save_transporter(Request $request){

    try{
    	$transporter_number = 'TR-' . date('Ymd') . '-' . strtoupper(Str::random(4));
      DB::table('transporters')
      ->insert([
      	'name'=>$request->name,
      	'national_id'=>$request->national_id,
      	'email'=>$request->email,
      	'phone'=>$request->phone,
      	'vehicle_registration_number'=>$request->vehicle_registration_number,
      	'vehicle_type'=>$request->vehicle_type,
      	'transporter_number'=>$transporter_number
      ]); 

    $data = [
        'status'=>'success',
        'message'=>'Transporter registered successfully'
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
