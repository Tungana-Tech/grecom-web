<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;

use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

use Illuminate\Support\Str;

use App\Mail\CustomerOrder;

use App\Mail\AdminOrder;

class Products extends Controller
{

      public function view_order(Request $request){
        $title = "View Order - Nyuki Tech Digital Platform";

        $order = DB::table('orders')
        ->leftJoin('provinces', 'provinces.id', 'orders.province_id')
        ->leftJoin('cities', 'cities.id', 'orders.city')
        ->leftJoin('countries', 'countries.id', 'orders.country_id')
        ->where('orders.id', $request->id)
        ->select('orders.*', 'provinces.name as province_name', 'cities.name as city_name', 'countries.name as country_name')
        ->first();

        $items = DB::table('order_items')->where('order_id', $request->id)->get();



        return view('dashboard.view-order', compact('title', 'order', 'items'));
    }



      public function update_order_status(Request $request){

        try{

            DB::table('orders')
            ->where('id', $request->id)
            ->update([
            'status'=>$request->status
            ]);

            return json_encode([
            'status'=>'success',
            'message'=>'Changes saved'
            ]);

        }catch(\Exception $e){
            return json_encode([
            'status'=>'failed',
            'message'=>$e->getMessage()
            ]);
        }

    }



    public function delete_order(Request $request){

        try{

            DB::table('orders')
            ->where('id', $request->id)->delete();

            return json_encode([
            'status'=>'success',
            'message'=>'Order deleted'
            ]);

        }catch(\Exception $e){
            return json_encode([
            'status'=>'failed',
            'message'=>$e->getMessage()
            ]);
        }

    }



     public function orders(Request $request){
        $title = "Orders - Nyuki Tech Digital Platform";

        $orders = DB::table('orders')
            ->leftJoin('countries', 'countries.id', 'orders.country_id')
            ->select('orders.*', 'countries.name as country_name')
            ->orderBy('orders.created', 'desc');

        if ($request->filled('searchq')) {
            $orders->where('orders.name', 'like', '%' . $request->searchq . '%');
        }
        if ($request->filled('from_date')) {
            $orders->whereDate('orders.created', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $orders->whereDate('orders.created', '<=', $request->to_date);
        }
        if ($request->filled('order_type')) {
            if ($request->order_type === 'domestic') {
                $orders->whereNull('orders.country_id');
            } elseif ($request->order_type === 'international') {
                $orders->whereNotNull('orders.country_id');
            }
        }

        $orders = $orders->paginate(20);

        return view('dashboard.orders', compact('title', 'orders'));
    }


public function checkout_now(Request $request)
{

    $cart = session('cart');

    if (!$cart || count($cart) == 0) {
        return json_encode([
            'status'=>'failed',
            'message'=>'Your cart is empty!'
        ]); 
    }

    DB::beginTransaction();

    try {
        // Calculate total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        // Create order
        $order_no = 'ORD-' . strtoupper(Str::random(8));

        $isInternational = !empty($request->country_id);

        $orderId = DB::table('orders')->insertGetId([
            'order_no'       => $order_no,
            'name'           => $request->name,
            'phone'          => $request->phone,
            'email'          => $request->email,
            'address'        => $request->address,
            'payment_method' => $request->payment_method,
            'total'          => $total,
            'status'         => 'pending',
            'province_id'    => $isInternational ? null : $request->province_id,
            'city'           => $isInternational ? null : $request->city,
            'country_id'     => $isInternational ? $request->country_id : null,
            'intl_city'      => $isInternational ? $request->intl_city : null,
        ]);

        // Insert order items
        foreach ($cart as $item) {
            DB::table('order_items')->insert([
                'order_id'     => $orderId,
                'product_id'   => $item['product_id'],
                'product_name' => $item['name'],
                'price'        => $item['price'],
                'qty'          => $item['qty'],
                'sub_total'     => $item['price'] * $item['qty'],
                
            ]);
        }

        DB::commit();


        $details = ['order_no' => $order_no, 'order' => $request];

        notify_contact(
            $request->email ?? null,
            $request->phone ?? null,
            new CustomerOrder($details),
            "Hi {$request->name}, your order #{$order_no} has been placed successfully. We'll be in touch shortly. Thank you!",
            $request->name
        );

        // Internal logistics alert — always email regardless of channel setting
        Mail::to('logistics@grecomrdc.com')->send(new AdminOrder($details));

        // Clear cart
        session()->forget('cart');



        return json_encode([
        'status'=>'success',
        'message'=> __("Order submitted successfully") 
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return json_encode([
        'status'=>'failed',
        'message'=>$e->getMessage()
        ]);
    }
}



     public function checkout(Request $request){
        $title = "Checkout - Nyuki Tech Digital Platform";
        $provinces = DB::table('provinces')->orderBy('name', 'asc')->get();
        $countries = DB::table('countries')->orderBy('name', 'asc')->get();
        return view('checkout', compact('title', 'provinces', 'countries'));
    }


    public function remove_product_from_cart(Request $request)
{
    $cart = session()->get('cart');

    if (isset($cart[$request->product_id])) {
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);
    }

     return json_encode([
        'status'=>'success',
        'message'=>'Cart updated'
    ]);
}




    public function update_cart(Request $request)
{
    $cart = session()->get('cart');

    if (isset($cart[$request->product_id])) {
        $cart[$request->product_id]['qty'] = $request->qty;
        session()->put('cart', $cart);
    }

    return json_encode([
        'status'=>'success',
        'message'=>'Cart updated'
    ]);
}





     public function cart(Request $request){
        $title = "Cart - Nyuki Tech Digital Platform";

        return view('cart', compact('title'));
    }




 public function add_product_to_cart(Request $request)
{
    try {

        $productId = $request->product_id;
        $qty       = $request->qty ?? 1;

        $product = DB::table('products')->where('id', $request->product_id)->first();

        $cart = session()->get('cart', []);

        // If product already exists in cart  increase quantity
        if (isset($cart[$productId])) {
            $cart[$productId]['qty'] += $qty;
        } else {
            // Add new product
            $cart[$productId] = [
                'product_id' => $product->id,
                'name'       => $product->name,
                'description'=>$product->description,
                'price'      => $product->price,
                'qty'        => $qty,
                'image'      => $product->image,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'status'  => 'success',
            'message' => __('Product added to cart'),
            'cart'    => $cart
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'failed',
            'message' => $e->getMessage()
        ], 500);
    }
}





     public function buy_product(Request $request){
        $title = "Buy Product - Nyuki Tech Digital Platform";
        $product = DB::table('products')
        ->leftJoin('provinces', 'products.province_id', 'provinces.id')
         ->leftJoin('cities', 'products.city_id', 'cities.id')
         ->select('products.*', 'provinces.name as province_name', 'cities.name as city_name')
        ->where('products.id', $request->id)->first();

        return view('buy-product', compact('title', 'product'));
    }

    public function shop(Request $request){
        $title = "Shop - Nyuki Tech Digital Platform";
         $products = DB::table('products')
          ->leftJoin('provinces', 'products.province_id', 'provinces.id')
         ->leftJoin('cities', 'products.city_id', 'cities.id')
         ->select('products.*', 'provinces.name as province_name', 'cities.name as city_name')
         ->orderBy('products.name', 'asc')->get();

        return view('shop', compact('title', 'products'));
    }
    

        public function edit_product_now(Request $request){

        try{
            
            DB::table('products')
            ->where('id', $request->id)
            ->update([
                'name'=>$request->name,
                'price'=>$request->price,
                'description'=>$request->description,
                'province_id'=>$request->province_id,
                'city_id'=>$request->city_id,
                'address'=>$request->address
               
            ]);

            if($request->image){

                $image = DB::table('products')->where('id', $request->id)->value('image');

            $image_path = 'assets/product-images/'.$image;

            if($image!='' &&  file_exists($image_path)==true ){
                unlink($image_path);
            }


            //upload new 
            $new_image=time().rand(1000,1000000).'.'.$request->image->extension();
            $request->image->move('assets/product-images/', $new_image);

             DB::table('products')
            ->where('id', $request->id)
            ->update([
                'image'=>$new_image
               
            ]);

            }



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



       public function edit_product(Request $request){
        $title = "Edit Products - Nyuki Tech Digital Platform";

        $product = DB::table('products')->where('id', $request->id)->first();

        $provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

        return view('dashboard.edit-product', compact('title', 'product', 'provinces'));
    }



        public function delete_product_now(Request $request){

        try{
            
            $image = DB::table('products')->where('id', $request->id)->value('image');

            $image_path = 'assets/product-images/'.$image;

            if($image!='' &&  file_exists($image_path)==true ){
                unlink($image_path);
            }

            DB::table('products')->where('id', $request->id)->delete();

            $data = [
                'status'=>'success',
                'message'=>'Product  deleted'
            ];

        }catch(\Exception $e){
            $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
            ];
        }


        return json_encode($data);
    
    }


    public function view_products(Request $request){
        $title = "View Products - Nyuki Tech Digital Platform";

        $products = DB::table('products')
        ->leftJoin('provinces', 'products.province_id', 'provinces.id')
         ->leftJoin('cities', 'products.city_id', 'cities.id')
         ->select('products.*', 'provinces.name as province_name', 'cities.name as city_name');


         if ($request->filled('searchq')) {
    $products->where('products.name', 'like', '%' . $request->searchq . '%');
}

// From date only
if ($request->filled('from_date')) {
    $products->whereDate('products.created', '>=', $request->from_date);
}

// To date only
if ($request->filled('to_date')) {
    $products->whereDate('products.created', '<=', $request->to_date);
}




    $products = $products->orderBy('products.name', 'asc')->paginate(20);

        return view('dashboard.view-products', compact('title', 'products'));
    }



    public function save_product(Request $request){

        try{
            $image=time().rand(1000,1000000).'.'.$request->image->extension();
            $product_id = DB::table('products')
            ->insertGetId([
                'name'=>$request->name,
                'price'=>$request->price,
                'description'=>$request->description,
                'image'=>$image,
                'province_id'=>$request->province_id,
                'city_id'=>$request->city_id,
                'address'=>$request->address
            ]);
            $request->image->move('assets/product-images/', $image);

            $data = [
                'status'=>'success',
                'message'=> __("Product added successfully")
            ];

        }catch(\Exception $e){
            $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
            ];
        }


        return json_encode($data);
    
    }



  public function new_product(Request $request){
        $title = "New Product - Nyuki Tech Digital Platform";
        $provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

        return view('dashboard.new-product', compact('title', 'provinces'));
    }

}
