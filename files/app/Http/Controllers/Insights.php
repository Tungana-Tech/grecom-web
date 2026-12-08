<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;
use App\Services\Sms;
use App\AI\AI;

use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

use App\Mail\NewInsight;

class Insights extends Controller
{  

	public function save_bulk_insight(Request $request)
{
    try {

        $cluster_ids = $request->clusters ?? [];
        $cooperative_ids = $request->cooperatives ?? [];
        $province_ids = $request->provinces ?? [];

        // Upload photo once
        $photo = '';
        if ($request->hasFile('photo')) {
            $photo = time() . rand(1000, 1000000) . '.' . $request->photo->extension();
            $request->photo->move('assets/insight-photos/', $photo);
        }

        // Get farmers from clusters
        $cluster_farmers = DB::table('users')
            ->join('farmer_details', 'farmer_details.user_id', 'users.id')
            ->whereIn('farmer_details.cluster_id', $cluster_ids)
            ->select('users.*')
            ->get();

        // Get farmers from cooperatives
        $cooperative_farmers = DB::table('users')
            ->join('farmer_details', 'farmer_details.user_id', 'users.id')
            ->whereIn('farmer_details.cooperative_id', $cooperative_ids)
            ->select('users.*')
            ->get();


             // Get farmers from provinces
        $province_farmers = DB::table('users')
            ->join('farmer_details', 'farmer_details.user_id', 'users.id')
            ->whereIn('farmer_details.province_id', $province_ids)
            ->select('users.*')
            ->get();

        // Merge all farmers
        $farmers = $cluster_farmers->merge($cooperative_farmers)->unique('id');

        $farmers = $farmers->merge($province_farmers)->unique('id');

        foreach ($farmers as $farmer) {

            $insight_id = DB::table('insights')->insertGetId([
                'farmer_id' => $farmer->id,
                'title' => $request->title,
                'description' => $request->description,
                'photo' => $photo,
                'sender_id'=>session('user_id')
            ]);

            DB::table('notifications')->insert([
                'user_id' => $farmer->id,
                'title'   => $request->title,
                'message' => $request->description,
                'created' => now(),
                'seen'    => 0,
            ]);

            $channel = get_notification_channel();

            if (in_array($channel, ['sms', 'both']) && !empty($farmer->phone)) {
                $sms = new Sms();
                $sms->send_sms($farmer->phone, $request->description);
            }

            if (in_array($channel, ['email', 'both']) && filter_var($farmer->email, FILTER_VALIDATE_EMAIL)) {
                $details = [
                    'name' => $farmer->name,
                    'photo' => $photo,
                    'request' => $request
                ];
                Mail::to($farmer->email)->send(new NewInsight($details));
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => __("Insight sent successfully")
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => 'failed',
            'message' => $e->getMessage()
        ]);
    }
}




	public function my_insights(Request $request){
$title = "My Chat Box - Nyuki Tech Digital Platform";



$insights = DB::table('insights')->where('farmer_id', session('user_id') )->orderBy('created', 'desc')->get();

return view('dashboard.my-insights', compact('title', 'insights'));
}



public function save_insight(Request $request){

try{


$insight_id =  DB::table('insights')
->insertGetId([
'farmer_id'=>$request->farmer_id,
'title'=>$request->title,
'description'=>$request->description,
'sender_id'=>session('user_id')
]);

$photo = '';

if($request->photo){
$photo=time().rand(1000,1000000).'.'.$request->photo->extension();
$req=$request->photo->move('assets/insight-photos/', $photo);
DB::table('insights')
->where('id',$insight_id)
->update([
'photo'=>$photo
]);
}

$farmer = DB::table('users')->where('id', $request->farmer_id)->first();

        DB::table('notifications')->insert([
            'user_id' => $farmer->id,
            'title'   => $request->title,
            'message' => $request->description,
            'created' => now(),
            'seen'    => 0,
        ]);

        $channel = get_notification_channel();

        if (in_array($channel, ['sms', 'both']) && !empty($farmer->phone)) {
            $sms = new Sms();
            $sms_response = $sms->send_sms($farmer->phone, $request->description);
            \Illuminate\Support\Facades\Log::info('Insight SMS', [
                'phone'    => $farmer->phone,
                'status'   => $sms_response['status'],
                'response' => $sms_response['response'],
            ]);
        }

        if (in_array($channel, ['email', 'both']) && filter_var($farmer->email, FILTER_VALIDATE_EMAIL)) {
            $details = ['name' => $farmer->name, 'photo' => $photo, 'request' => $request];
            Mail::to($farmer->email)->send(new NewInsight($details));
        }

$data = [
'status'=>'success',
'message'=>'Insight sent',
'farmer_id'=>$request->farmer_id
];

return response()->json([
            'status' => 'success',
            'message' => __("Insight sent successfully")
        ]);

}catch(\Exception $e){
$data = [
'status'=>'failed',
'message'=> $e->getMessage()
];
}

return json_encode($data);

}

public function insights(Request $request){
$title = "Chat Box - Nyuki Tech Digital Platform";

$farmers = DB::table('users')->where('role', 1)->orderBy('name', 'asc')->get();

$farmer_id = $request->input('farmer_id');

$selected_farmer = DB::table('users')->where('id', $farmer_id)->first();

$insights = DB::table('insights')->where('farmer_id', $farmer_id)->orderBy('created', 'desc')->get();

$clusters = DB::table('clusters')->orderBy('name', 'asc')->get();
$cooperatives = DB::table('cooperatives')->orderBy('name', 'asc')->get();
$provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

return view('dashboard.insights', compact('title', 'farmers', 'selected_farmer', 'insights', 'clusters', 'cooperatives', 'provinces' ));
}


public function token_gen(){
$ai = new AI();
$ai = $ai->generate_insight('Provide insights based on humidity 78 temperature 28 for a bee keeper in Goma');

return $ai;

}


public function generate_ai_insight(Request $request){
    try{

      $ai = new AI();
$res = $ai->generate_insight($request->prompt);

$insight = $res->data->response;
$prompt_hash = $res->data->prompt_hash;

DB::table('ai_insights')
->insert([
'user_id'=>session('user_id'),
'prompt_hash'=>$prompt_hash,
'prompt'=>$request->prompt,
'response'=>$insight,
'status'=>'completed',
'created_at'=>now(),
'updated_at'=>now()
]);


return json_encode([
'status'=>'success',
'message'=>'Insight generated',
'insight'=>$insight,
'callback'=>$res
]);  

    }catch(\Exception $e){
        return json_encode([
            'status'=>'failed',
            'message'=>'Something went wrong!',
            'insight'=>null,
            'callback'=>$callback
        ]);
    }
}


public function get_ai_response_history(Request $request){

    try{

        $responses = DB::table('ai_insights')
        ->where('user_id', session('user_id'))
        ->orderBy('created_at', 'desc')
        ->get();

        return json_encode([
        'status'=>'success',
        'message'=>'success',
        'responses'=>$responses
        ]);

    }catch(\Exception $e){
        return json_encode([
        'status'=>'failed',
        'message'=>'Something went wrong!',
        'responses'=>null
        ]);
    }

}

}
