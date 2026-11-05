<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;

use Illuminate\Support\Facades\Mail;

use App\Services\Sms;

use App\Mail\FarmerPayment;

use Maatwebsite\Excel\Facades\Excel;


use App\Exports\PaymentsExport;



class Payments extends Controller
{

        public function export_payments(Request $request)
{
return Excel::download(
new PaymentsExport($request),
'payments.xlsx'
);
}



    public function my_payments(Request $request){
$title = 'My Payments - Nyuki Tech Digital Platform';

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
    ->where('p.farmer_id', session('user_id'))
    ->orderByDesc('p.created');

    if ($request->filled('searchq')) {
    $payments->where('u.name', 'like', '%' . $request->searchq . '%');
}

// From date only
if ($request->filled('from_date')) {
    $payments->whereDate('p.paid_at', '>=', $request->from_date);
}

// To date only
if ($request->filled('to_date')) {
    $payments->whereDate('p.paid_at', '<=', $request->to_date);
}




$payments = $payments->get();


return view('dashboard.my-payments', compact('title', 'payments'));

}





        public function record_payment_now(Request $request){

    try{

         DB::table('payments')
         ->where('id', $request->id)
        ->update([
        'reference'=>$request->reference,
        'payment_method'=>$request->payment_method,
        'status'=>'paid',
        'paid_at'=>$request->paid_at
        ]);

        $farmer_id = DB::table('payments')->where('id', $request->id)->value('farmer_id');
        $farmer = DB::table('users')->where('id', $farmer_id)->first();

        $payment = DB::table('payments')->where('id', $request->id)->first();
        $collection_batch_id = DB::table('honey_collection')->where('id', $payment->collection_id)->value('batch_id');

        $currency = DB::table('payment_settings')->value('currency');


        $message = "Hi {$farmer->name},\n\n" .
            "You have received {$currency} {$payment->amount} from Nyuki Tech Digital Platform.\n" .
            "Collection Batch ID: {$collection_batch_id}\n" .
            "Payment Method: {$request->payment_method}\n" .
            "Payment Reference: {$payment->reference}\n" .
            "Date Paid: {$request->paid_at}";

        DB::table('notifications')->insert([
            'user_id' => $farmer_id,
            'message' => $message,
            'created' => now(),
            'title' => __('Payments')
        ]);

        $channel = get_notification_channel();

        if (in_array($channel, ['sms', 'both']) && !empty($farmer->phone)) {
            $sms = new Sms();
            $sms->send_sms($farmer->phone, $message);
        }

        if (in_array($channel, ['email', 'both'])) {
            $details = ['name' => $farmer->name, 'request' => $request, 'payment' => $payment, 'collection_batch_id' => $collection_batch_id, 'global_currency' => $currency];
            Mail::to($farmer->email)->send(new FarmerPayment($details));
        }

    $data = [
        'status'=>'success',
        'message'=>'Payment recorded'
    ];

    }catch(\Exception $e){

    $data = [
        'status'=>'failed',
        'message'=>$e->getMessage()
    ];

    }


    return json_encode($data);

}




    public function record_payment(Request $request){
$title = 'Record Payment - Nyuki Tech Digital Platform';

$payment = DB::table('payments')->where('id', $request->id)->first();

return view('dashboard.record-payment', compact('title', 'payment'));

}




public function payments(Request $request){
$title = 'Payments - Nyuki Tech Digital Platform';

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
    );

// Search by Farmer name
if ($request->filled('searchq')) {
    $payments->where('u.name', 'like', '%' . $request->searchq . '%');
}

// From date only
if ($request->filled('from_date')) {
    $payments->whereDate('p.paid_at', '>=', $request->from_date);
}

// To date only
if ($request->filled('to_date')) {
    $payments->whereDate('p.paid_at', '<=', $request->to_date);
}



 $payments  = $payments->orderByDesc('p.created')
    ->get();


return view('dashboard.payments', compact('title', 'payments'));

}




	public function update_payment_settings(Request $request){

    try{

        DB::table('payment_settings')
            ->update([
                'currency' => $request->currency,
                'farmer_price_per_kg' => $request->farmer_price_per_kg,
                'notification_channel' => $request->notification_channel ?? 'both',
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


public function payment_settings(Request $request){
$title = 'Payment Settings - Nyuki Tech Digital Platform';

$payment_settings = DB::table('payment_settings')->first();

return view('dashboard.payment-settings', compact('title', 'payment_settings'));

}

}
