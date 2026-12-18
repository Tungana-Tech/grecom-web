<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegisterFarmer;
use Carbon\Carbon;

use App\Exports\FarmersExport;
use App\Exports\FarmsExport;
use Maatwebsite\Excel\Facades\Excel;

use App\Services\Sms;

use Illuminate\Support\Str;




class Farmers extends Controller
{


public function my_farms(Request $request)
{
$title = 'My Apiaries - Nyuki Tech Digital Platform';

$farms = DB::table('farm_assignments')
->join('farms', 'farms.id', 'farm_assignments.farm_id')
->where('farm_assignments.farmer_id', session('user_id'))
->select('farms.*')
->orderBy('farm_assignments.date_assigned', 'desc')
->paginate(20)->withQueryString();



foreach($farms as $f){
$f->hives = DB::table('hive_assignment')->where('farm_id', $f->id)->count();

$f->devices = DB::table('device_assignment')
->join('hives', 'device_assignment.hive_id', 'hives.id')
->join('hive_assignment', 'hive_assignment.hive_id', 'hives.id')
->where('hive_assignment.farm_id', $f->id )
->count();

}

return view('dashboard.my-farms', compact('title', 'farms' ));

}




    public function delete_farm_image(Request $request){

try{

$image = DB::table('farm_images')->where('id', $request->id)->value('image');

$image_path = 'assets/farm-images/'.$image;

if($image!='' && file_exists($image_path)==true){
unlink($image_path);
}

DB::table('farm_images')
->where('id', $request->id)
->delete();

$data = [
'status'=>'success',
'message'=>'Image deleted'
];

}catch(\Exception $e){
$data = [
'status'=>'failed',
'message'=>$e->getMessage()
];
}

return json_encode($data);

}



public function upload_farm_images(Request $request){

try{

if($request->images){

    $images = $request->images;
    foreach($images as $i){
        $image=time().rand(1000,1000000).'.'.$i->extension();

        DB::table('farm_images')
        ->insert([
        'farm_id'=>$request->farm_id,
        'image'=>$image,
        'description'=>$request->description
        ]);

        $i->move('assets/farm-images/', $image);
    }

}

$data = [
'status'=>'success',
'message'=>'Images saved'
];

}catch(\Exception $e){
$data = [
'status'=>'failed',
'message'=>$e->getMessage()
];
}

return json_encode($data);

}



public function view_farm(Request $request)
{
$title = 'View Farm - Nyuki Tech Digital Platform';

$farm = DB::table('farms')
->leftJoin('provinces', 'farms.province_id', 'provinces.id')
->leftJoin('cities', 'farms.city', 'cities.id')
->where('farms.id', $request->id)
->select('farms.*', 'provinces.name as province_name', 'cities.name as city_name')
->first();

$farm_id = $request->id;


$farm->hives = DB::table('hive_assignment')->where('farm_id', $farm->id)->count();

$farm->devices = DB::table('device_assignment')
->join('hives', 'device_assignment.hive_id', 'hives.id')
->join('hive_assignment', 'hive_assignment.hive_id', 'hives.id')
->where('hive_assignment.farm_id', $farm->id )
->count();


$collection_count = DB::table('honey_collection')
    ->where('farm_id', $request->id)
    ->count();

$total_qty_collected = DB::table('honey_collection')
    ->where('farm_id', $request->id)
    ->sum('qty');

$images = DB::table('farm_images')->where('farm_id', $request->id)->orderBy('created', 'desc')->get();


//get my hives 
$hives = DB::table('hives')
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



return view('dashboard.view-farm', compact('title', 'farm', 'images', 'collection_count', 'total_qty_collected', 'hives' ));

}


public function farmer_farms(Request $request)
{
$title = 'Beekeeper Apiaries - Nyuki Tech Digital Platform';


$farmer = DB::table('users')->where('id', $request->id)->first();

$farms = DB::table('farms')
->join('farm_assignments', 'farm_assignments.farm_id', 'farms.id')
->where('farm_assignments.farmer_id', $request->id)
->orderBy('farm_assignments.created', 'desc')
->get();


return view('dashboard.farmer-farms', compact('title', 'farmer', 'farms'));

}






public function farmer_payments(Request $request)
{
$title = 'Farmer Payments - Nyuki Tech Digital Platform';

$payments = DB::table('payments as p')
->join('users as u', 'u.id', '=', 'p.farmer_id')
->join('honey_collection as c', 'c.id', '=', 'p.collection_id')
->select(
'p.id',
'p.amount',
'p.status',
'p.payment_method',
'p.paid_at',
'p.created',

'u.name as farmer_name',
'u.phone as farmer_phone',

'c.batch_id',
'c.qty',
'c.id as collection_id'
)
->where('p.farmer_id', $request->id)
->orderByDesc('p.created')
->get();

$farmer = DB::table('users')->where('id', $request->id)->first();

$total_payments = DB::table('payments')
->where('status', 'paid')
->where('farmer_id', $request->id)
->sum('amount');

$pending_payouts = DB::table('payments')
->where('status', 'pending')
->where('farmer_id', $request->id)
->sum('amount');

return view('dashboard.farmer-payments', compact('title', 'payments', 'farmer', 'total_payments', 'pending_payouts'));

}




public function delete_farm_assignment(Request $request){

try{

DB::table('farm_assignments')
->where('id', $request->id)
->delete();

$data = [
'status'=>'success',
'message'=>'Assignment deleted'
];

}catch(\Exception $e){
$data = [
'status'=>'failed',
'message'=>$e->getMessage()
];
}

return json_encode($data);

}





public function edit_farm_assignment_now(Request $request){

try{

DB::table('farm_assignments')
->where('id', $request->id)
->update([
'active'=>$request->active,
'date_assigned'=>$request->date_assigned,
'partner_id'=>$request->partner_id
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







public function edit_farm_assignment(Request $request)
{
$title = 'Edit Farm Assignment - Nyuki Tech Digital Platform';
$assignment = DB::table('farm_assignments')->where('id', $request->id)->first();

$partners = DB::table('users')
->join('partner_details', 'partner_details.user_id', '=', 'users.id')
->where('users.role', 7)
->select(
'users.*',
'partner_details.country',
'partner_details.organization_name'
)
->orderBy('partner_details.organization_name', 'asc')->get();


return view('dashboard.edit-farm-assignment', compact('title', 'assignment', 'partners'));

}




public function assign_farm_now(Request $request){

try{

$check = DB::table('farm_assignments')->where('farm_id', $request->farm_id)->where('active', 1)->first();

if($check){

$data = [
'status'=>'failed',
'message'=>'Farm is already assigned to a farmer'
];

}else{

DB::table('farm_assignments')
->insert([
'date_assigned'=>$request->date_assigned,
'farm_id'=>$request->farm_id,
'farmer_id'=>$request->farmer_id,
'partner_id'=>$request->partner_id
]);

$data = [
'status'=>'success',
'message'=>'Farm assigned'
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



public function assign_farm(Request $request)
{
$title = 'Assign Farm - Nyuki Tech Digital Platform';
$farmers = DB::table('users')->where('role', 1)->orderBy('name', 'asc')->get();
$farms = DB::table('farms')->orderBy('name', 'asc')->get();

$partners = DB::table('users')
->join('partner_details', 'partner_details.user_id', '=', 'users.id')
->where('users.role', 7)
->select(
'users.*',
'partner_details.country',
'partner_details.organization_name'
)
->orderBy('partner_details.organization_name', 'asc')->get();




return view('dashboard.assign-farm', compact('title', 'farmers', 'farms', 'partners'));

}



public function farm_assignments(Request $request)
{
$title = 'Farm Assignments - Nyuki Tech Digital Platform';

$assignments = DB::table('farm_assignments')
->join('farms', 'farms.id', 'farm_assignments.farm_id')
->join('users', 'users.id', 'farm_assignments.farmer_id')
->select('farm_assignments.*', 'users.name as farmer_name', 'farms.name as farm_name' )
->get();

return view('dashboard.farm-assignments', compact('title', 'assignments'));

}




public function delete_farm_now(Request $request){

try{

DB::table('farms')
->where('id', $request->id)
->delete();

$data = [
'status'=>'success',
'message'=>'Farm deleted'
];

}catch(\Exception $e){
$data = [
'status'=>'failed',
'message'=>$e->getMessage()
];
}

return json_encode($data);

}



public function delete_farmer_now(Request $request){

try{

DB::table('users')
->where('id', $request->id)
->delete();

$data = [
'status'=>'success',
'message'=>'Farmer deleted'
];

}catch(\Exception $e){
$data = [
'status'=>'failed',
'message'=>$e->getMessage()
];
}

return json_encode($data);

}



public function update_farmer_password(Request $request){

try{

DB::table('users')
->where('id', $request->id)
->update([
'password'=>bcrypt($request->password)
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




public function edit_farmer_now(Request $request){

try{

DB::table('users')
->where('id', $request->id)
->update([
'name'=>$request->name,
'gender'=>$request->gender,
'phone'=>$request->phone,
'city'=>$request->city,
'address'=>$request->address,
'national_id'=>$request->national_id,
'dob'=>$request->dob,
]);


DB::table('farmer_details')
->where('user_id', $request->id)
->update([
'category'=>$request->category,
'payment_method'=>$request->payment_method,
'payment_reference'=>$request->payment_reference,
'cluster_id'=>$request->cluster_id,
'cooperative_id'=>$request->cooperative_id,
'province_id'=>$request->province_id
]);


//check if photo is being uploaded 
if($request->photo){

//delete the old photo first
$result = DB::select('select * from users where id=? ', [ $request->id ] );
if(count($result)>0){
foreach($result as $r){
if($r->photo!='' && file_exists('assets/profile-photos/'.$r->photo)){
unlink('assets/profile-photos/'.$r->photo);
}
}
}



$photo=time().rand(1000,1000000).'.'.$request->photo->extension();


//insert photo
DB::update('update users set photo=? where id=? ',[$photo, $request->id ]);
$req=$request->photo->move('assets/profile-photos/', $photo);

}


$data = [
'status'=>'success',
'message'=>'Changes saved',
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



public function get_farm_details(Request $request){

try{

$farm_id = $request->farm_id;

$details = DB::table('farms')->where('id', $farm_id)->first();

$data = [
'status'=>'success',
'message'=>'success',
'details'=>$details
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




public function view_farms(Request $request)
{
$title = 'Apiaries - Nyuki Tech Digital Platform';

$farms = DB::table('farms')
->leftJoin('provinces','provinces.id', 'farms.province_id')
->leftJoin('cities', 'cities.id', 'farms.city')
->select('farms.*', 'provinces.name as province_name', 'cities.name as city' )
->orderBy('created', 'desc');

// Search by Farm name
if ($request->filled('searchq')) {
$farms->where(
'farms.name',
'like',
'%' . $request->searchq . '%'
);
}

//assign pagination
$farms = $farms->paginate(20)->withQueryString();

foreach($farms as $f){
$f->hives = DB::table('hive_assignment')->where('farm_id', $f->id)->count();

$f->devices = DB::table('device_assignment')
->join('hives', 'device_assignment.hive_id', 'hives.id')
->join('hive_assignment', 'hive_assignment.hive_id', 'hives.id')
->where('hive_assignment.farm_id', $f->id )
->count();

}

return view('dashboard.view-farms', compact('title', 'farms'));
}




public function save_farm(Request $request){

try{

$farm_id = DB::table('farms')
->insertGetId([
'name'=>$request->name,
'size'=>$request->size,
'city'=>$request->city,
'address'=>$request->address,
'latitude'=>$request->latitude,
'longitude'=>$request->longitude,
'province_id'=>$request->province_id,
'hive_langstroth'=>$request->hive_langstroth ?? 0,
'hive_ktb'=>$request->hive_ktb ?? 0,
'hive_log'=>$request->hive_log ?? 0,
'total_hives'=>$request->total_hives ?? 0
]);

if($request->partner_id){
    $partner_id = $request->partner_id;
}else{
    $partner_id = null;
}

//check if assign farmer is yes 
if($request->assign_farmer=='yes'){
DB::table('farm_assignments')
->insert([
'farm_id'=>$farm_id,
'farmer_id'=>$request->farmer_id,
'partner_id'=>$partner_id,
'date_assigned'=>date('Y-m-d')
]);

}

$data = [
'status'=>'success',
'message'=>'Farm registered successfully'
];

}catch(\Exception $e){
$data = [
'status'=>'failed',
'message'=>$e->getMessage()
];
}

return json_encode($data);

}



public function register_farm(){
$title = 'Register Apiary - Nyuki Tech Digital Platform';

$farmers = DB::table('users')
->join('farmer_details', 'farmer_details.user_id', '=', 'users.id')
->where('users.role', 1)
->select(
'users.*',
'farmer_details.category',
'farmer_details.farmer_number'
)
->orderBy('farmer_details.farmer_number', 'asc')
->get();

$provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

$partners = DB::table('users')
->join('partner_details', 'partner_details.user_id', '=', 'users.id')
->where('users.role', 7)
->select(
'users.*',
'partner_details.country',
'partner_details.organization_name'
)
->orderBy('partner_details.organization_name', 'asc')->get();


return view('dashboard.register-farm', compact('title', 'farmers', 'provinces', 'partners'));

}


public function export_farmers(Request $request)
{
return Excel::download(
new FarmersExport($request->searchq),
'farmers.xlsx'
);
}


public function export_farms(Request $request)
{
return Excel::download(
new FarmsExport($request->searchq),
'farms.xlsx'
);
}



public function view_farmers(Request $request)
{
$title = 'Beekeepers - Nyuki Tech Digital Platform';

$farmers = DB::table('users')
->join('farmer_details', 'farmer_details.user_id', '=', 'users.id')
->leftJoin('provinces', 'provinces.id', 'farmer_details.province_id')
->leftJoin('cities', 'cities.id', 'users.city')
->where('users.role', 1)
->select(
'users.*',
'farmer_details.category',
'farmer_details.farmer_number',
'provinces.name as province_name',
'cities.name as city'
)
->orderBy('users.created', 'desc');

// Search by Farmer Number
if ($request->filled('searchq')) {
$farmers->where(
'farmer_details.farmer_number',
'like',
'%' . $request->searchq . '%'
);
}

//assign pagination
$farmers = $farmers->paginate(20)->withQueryString();



return view('dashboard.view-farmers', compact('title', 'farmers'));
}


public function register_farmer(){
$title = 'Register Beekeeper - Nyuki Tech Digital Platform';
$clusters = DB::table('clusters')->orderBy('name', 'asc')->get();
$cooperatives = DB::table('cooperatives')->orderBy('name', 'asc')->get();
$provinces = DB::table('provinces')->orderBy('name', 'asc')->get();


return view('dashboard.register-farmer', compact('title', 'clusters', 'cooperatives', 'provinces'));

}



private function generate_farmer_number(): string
{
    return 'FRM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
}



private function generate_farmer_number_old(): string
{
$prefix = 'FRM';

$lastNumber = DB::table('users')
->orderBy('id', 'desc')
->value('id');

if ($lastNumber) {
$lastIncrement = (int) substr($lastNumber, -6);
$nextIncrement = $lastIncrement + 1;
} else {
$nextIncrement = 1;
}

return $prefix . '-' . str_pad($nextIncrement, 6, '0', STR_PAD_LEFT);
}




public function save_farmer(Request $request){
try{

$result = DB::table('users')
->where('email', $request->email)->first();

$check_phone = DB::table('users')
->where('phone', $request->phone)->first();


if($result){
$data = [
'status'=>'failed',
'message'=>__('Email already exists!')
];
}else if($check_phone){
$data = [
'status'=>'failed',
'message'=>__('Phone number already exists!')
];
} else{
$password = rand(10000,100000);

$user_id =  DB::table('users')
->insertGetId([
'name'=>$request->name,
'gender'=>$request->gender,
'phone'=>$request->phone,
'email'=>$request->email,
'city'=>$request->city,
'address'=>$request->address,
'national_id'=>$request->national_id,
'dob'=>$request->dob,
'role'=>1,
'user_hash'=>md5($request->email),
'password'=>bcrypt($password)

]);

$farmer_number = $this->generate_farmer_number();
DB::table('farmer_details')
->insert([
'user_id'=>$user_id,
'category'=>$request->category,
'farmer_number'=>$farmer_number,
'payment_method'=>$request->payment_method,
'payment_reference'=>$request->payment_reference,
'cluster_id'=>$request->cluster_id,
'cooperative_id'=>$request->cooperative_id,
'province_id'=>$request->province_id
]);

//check if photo is being uploaded 
if($request->photo){

$photo=time().rand(1000,1000000).'.'.$request->photo->extension();


//insert photo
DB::update('update users set photo=? where id=? ',[$photo, $user_id ]);
$req=$request->photo->move('assets/profile-photos/', $photo);

}

$phone = $request->phone;

$message = __("Welcome")." {$request->name} ".__("Your account at Nyuki Digital Platform has been successfully created.").

__("Registration Number: ")."{$farmer_number}".

__("Login Details:").

__("Email: ")."{$request->email}".
__("Password: ").

"{$password}";


        $channel = get_notification_channel();

        if (in_array($channel, ['sms', 'both']) && !empty($phone)) {
            $sms = new Sms();
            $sms->send_sms($phone, $message);
        }

        if (in_array($channel, ['email', 'both'])) {
            $details = ['name' => $request->name, 'email' => $request->email, 'password' => $password, 'farmer_number' => $farmer_number];
            Mail::to($request->email)->send(new RegisterFarmer($details));
        }



$data = [
'status'=>'success',
'message'=>__('Farmer registered successfully')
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


public function edit_farmer(Request $request){
$title = 'Edit Beekeeper - Nyuki Tech Digital Platform';
$farmer = DB::table('users')
->where('users.id', $request->id)
->join('farmer_details', 'farmer_details.user_id', 'users.id')
->leftJoin('provinces', 'provinces.id', 'farmer_details.province_id')
->select('users.*', 'farmer_details.category', 'farmer_details.farmer_number','farmer_details.payment_method', 'farmer_details.payment_reference', 'farmer_details.cluster_id', 'farmer_details.cooperative_id', 'provinces.name as province_name', 'farmer_details.province_id')
->first();

$clusters = DB::table('clusters')->orderBy('name', 'asc')->get();

$cooperatives = DB::table('cooperatives')->orderBy('name', 'asc')->get();
$provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

return view('dashboard.edit-farmer', compact('title','farmer', 'clusters', 'cooperatives', 'provinces'  ));

}

public function view_farmer(Request $request){
$farmer = DB::table('users')
->where('users.id', $request->id)
->join('farmer_details', 'farmer_details.user_id', 'users.id')
->leftJoin('provinces', 'provinces.id', 'farmer_details.province_id')
->leftJoin('cities', 'cities.id', 'users.city')
->select('users.*', 'farmer_details.category', 'farmer_details.farmer_number', 'farmer_details.payment_method', 'farmer_details.payment_reference', 'farmer_details.cluster_id', 'farmer_details.cooperative_id', 'provinces.name as province_name', 'cities.name as city')
->first();

$cluster = DB::table('clusters')->where('id', $farmer->cluster_id)->first();
$cooperative = DB::table('cooperatives')->where('id', $farmer->cooperative_id)->first();


$clusters = DB::table('clusters')->orderBy('name', 'asc')->get();

$cooperatives = DB::table('cooperatives')->orderBy('name', 'asc')->get();


$title = $farmer->name.' - Nyuki Tech Digital Platform';

return view('dashboard.view-farmer', compact('title','farmer', 'cluster', 'cooperative', 'clusters', 'cooperatives'));

}


public function edit_farm(Request $request){
$title = 'Edit Apiary - Nyuki Tech Digital Platform';
$farm = DB::table('farms')->where('id', $request->id)->first();
$provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

return view('dashboard.edit-farm', compact('title','farm', 'provinces'));

}




public function edit_farm_now(Request $request){

try{

DB::table('farms')
->where('id', $request->id)
->update([
'name'=>$request->name,
'size'=>$request->size,
'city'=>$request->city,
'address'=>$request->address,
'latitude'=>$request->latitude,
'longitude'=>$request->longitude,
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





}
