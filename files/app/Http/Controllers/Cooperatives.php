<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;

use Illuminate\Support\Facades\Mail;

class Cooperatives extends Controller
{

        public function cooperative_farmers(Request $request){
$title = 'Cooperative Farmers - Nyuki Tech Digital Platform';

$cooperative = DB::table('cooperatives')->where('id', $request->id)->first();


$farmers = DB::table('users')
->join('farmer_details', 'farmer_details.user_id', '=', 'users.id')
->where('users.role', 1)
->where('farmer_details.cooperative_id', $request->id)
->select(
'users.*',
'farmer_details.category',
'farmer_details.farmer_number'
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

return view('dashboard.cooperative-farmers', compact('title', 'cooperative', 'farmers'));

}





        public function assign_cooperative(Request $request){

    try{

    DB::table('farmer_details')
    ->where('user_id', $request->user_id)
    ->update([
        'cooperative_id'=>$request->cooperative_id
    ]);  

    $data = [
        'status'=>'success',
        'message'=>'Cooperative assigned'
    ];     

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}




public function delete_cooperative(Request $request){

try{


    DB::table('cooperatives')
    ->where('id', $request->id)
    ->delete();

    $data = [
'status'=>'success',
'message'=>'Cooperative deleted'
];


}catch(\Exception $e){

$data = [
'status'=>'failed',
'message'=>$e->getMessage()
];

}


return json_encode($data);

}





public function edit_cooperative_now(Request $request){

try{


    DB::table('cooperatives')
    ->where('id', $request->id)
    ->update([
    'name'=>$request->name,
    'email'=>$request->email,
    'phone'=>$request->phone,
    'address'=>$request->address,
    'province_id'=>$request->province_id,
    'city'=>$request->city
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





    public function edit_cooperative(Request $request){

$title = 'Edit Cooperative - Nyuki Tech Digital Platform';
$cooperative = DB::table('cooperatives')->where('id', $request->id)->first();
$provinces = DB::table('provinces')->orderBy('name', 'asc')->get();
return view('dashboard.edit-cooperative', compact('title', 'cooperative', 'provinces'));

}


public function view_cooperatives(Request $request){

$title = 'View Cooperatives - Nyuki Tech Digital Platform';
$cooperatives = DB::table('cooperatives')
->leftJoin('provinces', 'provinces.id', 'cooperatives.province_id')
->leftJoin('cities', 'cities.id', 'cooperatives.city')
->select('cooperatives.*', 'provinces.name as province_name', 'cities.name as city')
->orderBy('cooperatives.created', 'desc')
->get();

foreach($cooperatives as $c){
    $c->farmers = DB::table('farmer_details')->where('cooperative_id', $c->id)->count();
}

return view('dashboard.view-cooperatives', compact('title', 'cooperatives'));

}


public function save_cooperative(Request $request){

try{

$check = DB::table('cooperatives')->where('name', $request->name)->first();

if($check){

$data = [
'status'=>'failed',
'message'=>'Cooperative already exists'
];

}else{

    DB::table('cooperatives')
    ->insert([
    'name'=>$request->name,
    'email'=>$request->email,
    'phone'=>$request->phone,
    'address'=>$request->address,
    'province_id'=>$request->province_id,
    'city'=>$request->city
    ]);

    $data = [
'status'=>'success',
'message'=>'Cooperative saved'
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




public function new_cooperative(Request $request){

$title = 'New Cooperative - Nyuki Tech Digital Platform';

$provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

return view('dashboard.new-cooperative', compact('title', 'provinces'));

}

}
