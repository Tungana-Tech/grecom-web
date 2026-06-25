<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;

use Illuminate\Support\Facades\Mail;

class Clusters extends Controller
{

    public function cluster_farmers(Request $request){
$title = 'Cluster Farmers - Nyuki Tech Digital Platform';

$cluster = DB::table('clusters')->where('id', $request->id)->first();


$farmers = DB::table('users')
->join('farmer_details', 'farmer_details.user_id', '=', 'users.id')
->where('users.role', 1)
->where('farmer_details.cluster_id', $request->id)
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

return view('dashboard.cluster-farmers', compact('title', 'cluster', 'farmers'));

}




           public function assign_cluster(Request $request){

    try{

    DB::table('farmer_details')
    ->where('user_id', $request->id)
    ->update([
        'cluster_id'=>$request->cluster_id
    ]);  

    $data = [
        'status'=>'success',
        'message'=>'Cluster assigned'
    ];     

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}





       public function delete_cluster(Request $request){

    try{

    DB::table('clusters')
    ->where('id', $request->id)
    ->delete();  

    $data = [
        'status'=>'success',
        'message'=>'Cluster deleted'
    ];     

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}






       public function edit_cluster_now(Request $request){

    try{

    DB::table('clusters')
    ->where('id', $request->id)
    ->update([
        'name'=>$request->name,
        'description'=>$request->description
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



    public function edit_cluster(Request $request){
$title = 'Edit Cluster - Nyuki Tech Digital Platform';
$cluster = DB::table('clusters')->where('id', $request->id)->first();

return view('dashboard.edit-cluster', compact('title', 'cluster'));

}




    public function view_clusters(Request $request){
$title = 'Clusters - Nyuki Tech Digital Platform';
$clusters = DB::table('clusters')->orderBy('created', 'desc');

if ($request->filled('searchq')) {
    $clusters->where('name', 'like', '%' . $request->searchq . '%');
}

// From date only
if ($request->filled('from_date')) {
    $clusters->whereDate('created', '>=', $request->from_date);
}

// To date only
if ($request->filled('to_date')) {
    $clusters->whereDate('created', '<=', $request->to_date);
}


$clusters = $clusters->get();

foreach($clusters as $c){
    $c->farmers = DB::table('farmer_details')->where('cluster_id', $c->id)->count();
}

return view('dashboard.view-clusters', compact('title', 'clusters' ));


}


       public function save_cluster(Request $request){

    try{

        $check = DB::table('clusters')->where('name', $request->name)->first();
        if($check){

             $data = [
        'status'=>'failed',
        'message'=>'Cluster already exists'
    ];

        }else{

            DB::table('clusters')
            ->insert([
                'name'=>$request->name,
                'description'=>$request->description
            ]);

             $data = [
        'status'=>'success',
        'message'=>'Cluster saved'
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




public function new_cluster(Request $request){
$title = 'New Cluster - Nyuki Tech Digital Platform';
return view('dashboard.new-cluster', compact('title'));

}

}
