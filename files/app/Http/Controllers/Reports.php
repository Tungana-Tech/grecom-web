<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;

use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class Reports extends Controller
{

     public function test_reports(Request $request){
$title = "Hives Reports - Nyuki Tech Digital Platform";
$from = request('from_date');
$to   = request('to_date');
 $year = request('year', now()->year);


$honey_summary = DB::table('honey_tests')
    ->when(request('from_date'), fn($q) =>
        $q->whereDate('date_tested', '>=', request('from_date'))
    )
    ->when(request('to_date'), fn($q) =>
        $q->whereDate('date_tested', '<=', request('to_date'))
    )
    ->select(
        DB::raw('COUNT(*) as total_tests'),
        DB::raw("SUM(CASE WHEN status = 'pass' THEN 1 ELSE 0 END) as passed_tests"),
        DB::raw("SUM(CASE WHEN status = 'fail' THEN 1 ELSE 0 END) as failed_tests"),
        DB::raw("SUM(CASE WHEN test_stage = 'Test 1' THEN qty ELSE 0 END) as stage1_qty"),
        DB::raw("SUM(CASE WHEN test_stage = 'Test 2' THEN qty ELSE 0 END) as stage2_qty")
    )
    ->first();

      //honey tests
    $test_status = DB::table('honey_tests')
     ->when(request('from_date'), fn($q) =>
        $q->whereDate('date_tested', '>=', request('from_date'))
    )
    ->when(request('to_date'), fn($q) =>
        $q->whereDate('date_tested', '<=', request('to_date'))
    )
    ->select('status', DB::raw('COUNT(*) as total'))
    ->groupBy('status')
    ->get();

    $test_labels = $test_status->pluck('status');
    $test_values = $test_status->pluck('total');




       //testing trends

$testing_trends = DB::table('honey_tests')
    ->selectRaw('
        MONTH(date_tested) as month,
        MONTHNAME(date_tested) as month_name,
        COUNT(id) as testing_frequency
    ')
    ->whereYear('date_tested', $year)
    ->groupBy('month', 'month_name')
    ->orderBy('month')
    ->get();

    $testing_months  = $testing_trends->pluck('month_name');
    $testing_frequency = $testing_trends->pluck('testing_frequency');


return view('dashboard.test-reports', compact('title', 'honey_summary', 'test_labels', 'test_values', 'testing_months', 'testing_frequency', 'year' ));
}




          public function order_reports(Request $request){
$title = "Order Reports - Nyuki Tech Digital Platform";
$from = request('from_date');
$to   = request('to_date');
 $year = request('year', now()->year);

$order_summary = DB::table('orders')
    ->when(request('from_date'), fn($q) =>
        $q->whereDate('created', '>=', request('from_date'))
    )
    ->when(request('to_date'), fn($q) =>
        $q->whereDate('created', '<=', request('to_date'))
    )
    ->select(
        DB::raw('COUNT(*) as total_orders'),
        DB::raw("SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) as completed_orders"),
        DB::raw("SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending_orders"),
        DB::raw("SUM(CASE WHEN status='cancelled' THEN 1 ELSE 0 END) as cancelled_orders"),
        DB::raw("SUM(total) as total_value"),
        DB::raw("AVG(total) as avg_order_value"),
        DB::raw("SUM(CASE WHEN country_id IS NULL THEN 1 ELSE 0 END) as domestic_orders"),
        DB::raw("SUM(CASE WHEN country_id IS NOT NULL THEN 1 ELSE 0 END) as international_orders"),
        DB::raw("SUM(CASE WHEN country_id IS NULL THEN total ELSE 0 END) as domestic_value"),
        DB::raw("SUM(CASE WHEN country_id IS NOT NULL THEN total ELSE 0 END) as international_value")
    )
    ->first();

    $orders = DB::table('orders as o')
    ->leftJoin('countries', 'countries.id', 'o.country_id')
    ->when(request('status'), fn($q) =>
        $q->where('o.status', request('status'))
    )
    ->when(request('from_date'), fn($q) =>
        $q->whereDate('o.created', '>=', request('from_date'))
    )
    ->when(request('to_date'), fn($q) =>
        $q->whereDate('o.created', '<=', request('to_date'))
    )
    ->when(request('order_type') === 'domestic', fn($q) =>
        $q->whereNull('o.country_id')
    )
    ->when(request('order_type') === 'international', fn($q) =>
        $q->whereNotNull('o.country_id')
    )
    ->select(
        'o.id',
        'o.order_no',
        'o.name',
        'o.email',
        'o.phone',
        'o.total',
        'o.status',
        'o.created',
        'o.country_id',
        'countries.name as country_name'
    )
    ->orderByDesc('o.created')
    ->paginate(20);


    $order_trends = DB::table('orders')
    ->selectRaw('
        MONTH(created) as month,
        MONTHNAME(created) as month_name,
        SUM(total) as total_amount
    ')
    ->whereYear('created', $year)
    ->groupBy('month', 'month_name')
    ->orderBy('month')
    ->get();

    $order_months  = $order_trends->pluck('month_name');
    $order_amounts = $order_trends->pluck('total_amount');



    $product_sales = DB::table('order_items as oi')
    ->join('products as p', 'p.id', '=', 'oi.product_id')
    ->join('orders as o', 'o.id', '=', 'oi.order_id')
    ->when(request('from_date'), fn($q) =>
        $q->whereDate('o.created', '>=', request('from_date'))
    )
    ->when(request('to_date'), fn($q) =>
        $q->whereDate('o.created', '<=', request('to_date'))
    )
    ->select(
        'p.id',
        'p.name as product_name',
        DB::raw('SUM(oi.qty) as total_qty'),
        DB::raw('SUM(oi.qty * oi.price) as total_value')
    )
    ->groupBy('p.id', 'p.name')
    ->orderByDesc('total_value')
    ->paginate(20);



return view('dashboard.order-reports', compact('title', 'order_summary', 'orders', 'order_months', 'order_amounts', 'year' , 'product_sales' ));
}

      public function hives_reports(Request $request){
$title = "Hives Reports - Nyuki Tech Digital Platform";
$from = request('from_date');
$to   = request('to_date');

$hive_summary = DB::table('hives')
 ->when(request('from_date'), fn($q) =>
    $q->whereDate('date_installed', '>=', request('from_date'))
)

 ->when(request('to_date'), fn($q) =>
    $q->whereDate('date_installed', '<=', request('to_date'))
)
    ->select(
        DB::raw('COUNT(*) as total_hives'),
        DB::raw("SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) as active_hives"),
        DB::raw("SUM(CASE WHEN status = 'Inactive' THEN 1 ELSE 0 END) as inactive_hives")
    )
    ->first();

$assigned_hives = DB::table('hive_assignment')
 ->when(request('from_date'), fn($q) =>
    $q->whereDate('date_assigned', '>=', request('from_date'))
)

 ->when(request('to_date'), fn($q) =>
    $q->whereDate('date_assigned', '<=', request('to_date'))
)
    ->distinct('hive_id')
    ->count('hive_id');


    $connected_hives = DB::table('device_assignment')
 ->when(request('from_date'), fn($q) =>
    $q->whereDate('date_assigned', '>=', request('from_date'))
)

 ->when(request('to_date'), fn($q) =>
    $q->whereDate('date_assigned', '<=', request('to_date'))
)
 ->where('status', 'Active')
    ->distinct('hive_id')
    ->count('hive_id');

$disconnected_hives  = $hive_summary->total_hives - $connected_hives;


return view('dashboard.hives-reports', compact('title', 'hive_summary', 'assigned_hives', 'connected_hives', 'disconnected_hives' ));
}





    public function payment_reports(Request $request){
$title = "Payment Reports - Nyuki Tech Digital Platform";
$from = request('from_date');
$to   = request('to_date');

 $year = request('year', now()->year);

$payment_summary = DB::table('payments')
    ->when(request('from_date'), fn($q) =>
    $q->whereDate('paid_at', '>=', request('from_date'))
)
->when(request('to_date'), fn($q) =>
    $q->whereDate('paid_at', '<=', request('to_date'))
)
    ->select(
        DB::raw("SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as total_paid"),
        DB::raw("SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) as total_pending"),
        DB::raw("COUNT(CASE WHEN status = 'paid' THEN 1 END) as paid_count"),
        DB::raw("COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_count")
    )
    ->first();


$top_farmers = DB::table('payments as p')
    ->join('users as u', 'u.id', '=', 'p.farmer_id') 
    ->where('p.status', 'paid')

    ->when(request('from_date'), fn($q) =>
    $q->whereDate('p.paid_at', '>=', request('from_date'))
)
->when(request('to_date'), fn($q) =>
    $q->whereDate('p.paid_at', '<=', request('to_date'))
)

    ->select(
        'u.id',
        'u.name as farmer_name',
        DB::raw('SUM(p.amount) as total_earned'),
        DB::raw('COUNT(p.id) as payments_count')
    )
    ->groupBy('u.id', 'u.name')
    ->orderByDesc('total_earned')
    ->limit(10)
    ->get();


    $payment_methods = DB::table('payments as p')
    ->where('p.status', 'paid')
    ->when(request('from_date') && request('to_date'), function ($q) {
        $q->whereBetween('p.paid_at', [
            request('from_date'),
            request('to_date')
        ]);
    })
    ->select(
        'p.payment_method',
        DB::raw('SUM(p.amount) as total_amount'),
        DB::raw('COUNT(p.id) as payments_count')
    )
    ->groupBy('p.payment_method')
    ->orderByDesc('total_amount')
    ->get();


       //payment trends

$payment_trends = DB::table('payments')
    ->selectRaw('
        MONTH(paid_at) as month,
        MONTHNAME(paid_at) as month_name,
        SUM(amount) as total_amount
    ')
    ->whereYear('paid_at', $year)
    ->where('status', 'paid')
    ->groupBy('month', 'month_name')
    ->orderBy('month')
    ->get();

    $payment_months  = $payment_trends->pluck('month_name');
    $payment_amounts = $payment_trends->pluck('total_amount');



return view('dashboard.payment-reports', compact('title', 'payment_summary', 'top_farmers', 'payment_methods', 'payment_months', 'payment_amounts', 'year' ));
}




public function honey_collection_reports(Request $request){
$title = "Honey Collection Reports - Nyuki Tech Digital Platform";
$from = request('from_date');
$to   = request('to_date');
$collection_year = request('collection_year', now()->year);



$summary = DB::table('honey_collection')
->when(request('from_date'), fn($q) =>
    $q->whereDate('date_collected', '>=', request('from_date'))
)
->when(request('to_date'), fn($q) =>
    $q->whereDate('date_collected', '<=', request('to_date'))
)
->selectRaw('
COUNT(*) as total_collections,
SUM(qty) as total_qty,
AVG(qty) as avg_qty
')
->first();

$unique_farmers = DB::table('honey_collection')
    ->when(request('from_date'), fn($q) =>
    $q->whereDate('date_collected', '>=', request('from_date'))
)
->when(request('to_date'), fn($q) =>
    $q->whereDate('date_collected', '<=', request('to_date'))
)
    ->distinct('farmer_id')
    ->count('farmer_id');


$by_farmer = DB::table('honey_collection')
    ->join('users', 'users.id', '=', 'honey_collection.farmer_id')
    ->when(request('from_date'), fn($q) =>
    $q->whereDate('date_collected', '>=', request('from_date'))
)
->when(request('to_date'), fn($q) =>
    $q->whereDate('date_collected', '<=', request('to_date'))
)
    ->select(
        'users.name',
        DB::raw('SUM(honey_collection.qty) as total_qty'),
        DB::raw('COUNT(*) as collections')
    )
    ->groupBy('users.id', 'users.name')
    ->orderByDesc('total_qty')
    ->limit(10)
    ->get();

$by_farms = DB::table('honey_collection')
    ->join('farms', 'farms.id', '=', 'honey_collection.farm_id')
    ->when(request('from_date'), fn($q) =>
    $q->whereDate('date_collected', '>=', request('from_date'))
)
->when(request('to_date'), fn($q) =>
    $q->whereDate('date_collected', '<=', request('to_date'))
)
    ->select(
        'farms.name',
        DB::raw('SUM(honey_collection.qty) as total_qty'),
        DB::raw('COUNT(*) as collections')
    )
    ->groupBy('farms.id', 'farms.name')
    ->orderByDesc('total_qty')
    ->limit(10)
    ->get();


$by_clusters = DB::table('honey_collection as hc')
    ->join('users as u', 'u.id', '=', 'hc.farmer_id')
    ->join('farmer_details as fd', 'fd.user_id', '=', 'u.id')
    ->join('clusters as c', 'c.id', '=', 'fd.cluster_id')
    ->when(request('from_date'), fn($q) =>
    $q->whereDate('hc.date_collected', '>=', request('from_date'))
)
->when(request('to_date'), fn($q) =>
    $q->whereDate('hc.date_collected', '<=', request('to_date'))
)
    ->select(
        'c.name as cluster_name',
        DB::raw('SUM(hc.qty) as total_qty'),
        DB::raw('COUNT(hc.id) as collections')
    )
    ->groupBy('c.id', 'c.name')
    ->orderByDesc('total_qty')
    ->limit(10)
    ->get();


      //honey collection trends

$collection_trends = DB::table('honey_collection')
    ->selectRaw('
        MONTH(date_collected) as month,
        MONTHNAME(date_collected) as month_name,
        SUM(qty) as total_amount
    ')
    ->whereYear('date_collected', $collection_year)
    ->groupBy('month', 'month_name')
    ->orderBy('month')
    ->get();

    $collection_months  = $collection_trends->pluck('month_name');
    $collection_amounts = $collection_trends->pluck('total_amount');




return view('dashboard.honey-collection-reports', compact('title', 'summary', 'unique_farmers', 'by_farmer', 'by_farms', 'by_clusters', 'collection_months', 'collection_amounts', 'collection_year'));
}





}
