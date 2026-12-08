<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;
use MongoDB\Client;

use Illuminate\Support\Facades\Mail;
use App\Mail\ForgotPassword;
use App\Mail\NewUser;
use App\Mail\OTP;
use App\Mail\ChangeAccountStatus;
use App\Services\Sms;
use Carbon\Carbon;

use Illuminate\Support\Str;

class Auth extends Controller
{

    public function delete_partner_now(Request $request){

        try{

            DB::table('users')->where('id', $request->id)->update(['deleted_at' => now()]);
            return json_encode([
            'status'=>'success',
            'message'=>'Partner moved to recycle bin'
            ]);

        }catch(\Exception $e){
            return json_encode([
            'status'=>'failed',
            'message'=>'Something went wrong!'

            ]);
        }

    }


    public function restore_partner(Request $request){
        try{
            DB::table('users')->where('id', $request->id)->update(['deleted_at' => null]);
            return json_encode(['status'=>'success', 'message'=>'Partner restored']);
        }catch(\Exception $e){
            return json_encode(['status'=>'failed', 'message'=>'Something went wrong!']);
        }
    }

    public function recycle_bin(Request $request){
        $title = 'Recycle Bin - Nyuki Tech Digital Platform';
        $deleted_partners = DB::table('users')
            ->join('partner_details', 'partner_details.user_id', '=', 'users.id')
            ->where('users.role', 7)
            ->whereNotNull('users.deleted_at')
            ->select('users.*', 'partner_details.organization_name', 'partner_details.tfp')
            ->orderBy('users.deleted_at', 'desc')
            ->get();
        return view('dashboard.recycle-bin', compact('title', 'deleted_partners'));
    }


        public function partner_projects(Request $request)
{
$title = 'Projects - Nyuki Tech Digital Platform';


$projects = DB::table('farm_assignments')
->join('farms', 'farms.id', 'farm_assignments.farm_id')
->join('users', 'users.id', 'farm_assignments.farmer_id')
->select('farm_assignments.*', 'users.name as farmer_name', 'farms.name as farm_name', 'farms.size as farm_size', 'farms.address as farm_address' )
->where('farm_assignments.partner_id', $request->id)
->get();

$partner = DB::table('partner_details')->where('user_id', $request->id)->first();

return view('dashboard.partner-projects', compact('title','projects', 'partner'));
}




    public function my_projects(Request $request)
{
$title = 'My Projects - Nyuki Tech Digital Platform';


$projects = DB::table('farm_assignments')
->join('farms', 'farms.id', 'farm_assignments.farm_id')
->join('users', 'users.id', 'farm_assignments.farmer_id')
->select('farm_assignments.*', 'users.name as farmer_name', 'farms.name as farm_name', 'farms.size as farm_size', 'farms.address as farm_address' )
->where('farm_assignments.partner_id', session('user_id'))
->get();

return view('dashboard.my-projects', compact('title','projects'));
}





public function view_partners(Request $request)
{
$title = 'Partners - Nyuki Tech Digital Platform';

$partners = DB::table('users')
->join('partner_details', 'partner_details.user_id', '=', 'users.id')
->where('users.role', 7)
->whereNull('users.deleted_at')
->select(
'users.*',
'partner_details.country',
'partner_details.organization_name',
'partner_details.tfp'
)
->orderBy('users.created', 'desc');

// Search by Farmer Number
if ($request->filled('searchq')) {
$partners->where(
'partner_details.organization_name',
'like',
'%' . $request->searchq . '%'
);
}

//assign pagination
$partners = $partners->paginate(20)->withQueryString();


return view('dashboard.view-partners', compact('title', 'partners'));
}



     public function verify_partner_otp(Request $request){

        try{

            if($request->otp==session('otp')){

                $result = DB::table('users')
->where('email', session('email'))->first();
if($result){
$data = [
'status'=>'failed',
'message'=>__('Email already exists!')
];
}else{


$user_id =  DB::table('users')
->insertGetId([
'name'=>session('name'),
'phone'=>session('phone'),
'email'=>session('email'),
'address'=>session('address'),
'national_id'=>session('national_id'),
'role'=>7,
'user_hash'=>md5(session('email')),
'password'=>bcrypt(session('password'))

]);


DB::table('partner_details')
->insert([
'user_id'=>$user_id,
'organization_name'=>session('organization_name'),
'country'=>session('country')
]);

//clear session data
Session::flush();


                 $data = [
                'status'=>'success',
                'message'=>'Email Verified'
            ];


}


            }else{

                 $data = [
                'status'=>'failed',
                'message'=>'The OTP is incorrect!'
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



    public function save_partner_info(Request $request){
        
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
}else{

    $otp = rand(1000,9999);

    Session([
'name'=>$request->name,
'phone'=>$request->phone,
'email'=>$request->email,
'country'=>$request->country,
'address'=>$request->address,
'national_id'=>$request->national_id,
'password'=>$request->password,
'organization_name'=>$request->organization_name,
'otp'=>$otp
]);


    $details = ['name' => $request->name, 'otp' => $otp];
    Mail::to($request->email)->send(new OTP($details));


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




    public function notifications(){
        $title = "Notifications";
        DB::table('notifications')
        ->where('user_id', session('user_id'))
        ->update([
        'seen'=>1
        ]);


        $notifications = DB::table('notifications')->where('user_id', session('user_id'))->orderBy('created', 'desc')->get();

        return view('dashboard.notifications', compact('title', 'notifications'));

    }

    public function get_notifications(){
        try{

            $notifications = DB::table('notifications')->where('user_id', session('user_id'))->where('seen', 0)->orderBy('created', 'desc')->get();

            return json_encode([
            'status'=>'success',
            'message'=>'success',
            'notifications'=>$notifications
            ]);


        }catch(\Exception $e){
            return json_encode([
            'status'=>'failed',
            'message'=>'Could not fetch notifications',
            'notifications'=>null
            ]);
        }
    }

    public function verify_farmercard(Request $request){

        $farmer_number = $request->farmer_number;

        $title = "Farmer Card Verified!";

        $farmer = DB::table('users')
->where('farmer_details.farmer_number', $farmer_number)
->join('farmer_details', 'farmer_details.user_id', 'users.id')
->leftJoin('provinces', 'provinces.id', 'farmer_details.province_id')
->leftJoin('cities', 'cities.id', 'users.city')
->select('users.*', 'farmer_details.category', 'farmer_details.farmer_number', 'farmer_details.payment_method', 'farmer_details.payment_reference', 'farmer_details.cluster_id', 'farmer_details.cooperative_id', 'provinces.name as province_name', 'cities.name as city')
->first();

        return view('verify-farmercard', compact('title', 'farmer'));

    }

    public function change_account_status(Request $request){
        try{

       $active =  $request->active;

       if($active==1){
        $active = 0;
       }else{
        $active = 1;
       }

       DB::table('users')->where('id', $request->id)
       ->update([
        'active'=>$active
       ]);

       $user = DB::table('users')
       ->where('id', $request->id)->first();

       $name = $user->name;

       if($active==1){
        $message = __("Your account has been activated.Use your email and password to login.");
        $subject = __("Account activated");
       }else{
        $subject = __("Account deactivated");
        $message = __("Your account has been deactivated.Contact Nyuki Tech for more informaiton");
       }

        $details = ['name' => $name, 'message' => $message, 'subject' => $subject];

        notify_contact(
            $user->email ?? null,
            $user->phone ?? null,
            new ChangeAccountStatus($details),
            "Hi {$name}, {$message}",
            $name
        );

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



     public function get_country_cities(Request $request){
        try{
            $cities = DB::table('international_cities')
                ->where('country_id', $request->country_id)
                ->orderBy('name', 'asc')
                ->get();
            $data = ['status'=>'success', 'cities'=>$cities];
        }catch(\Exception $e){
            $data = ['status'=>'failed', 'message'=>$e->getMessage()];
        }
        return json_encode($data);
    }

     public function get_province_cities(Request $request){
        try{

            $cities = DB::table('cities')
            ->where('province_id', $request->province_id)
            ->get();


        $data = [
        'status'=>'success',
        'cities'=>$cities
        ];


        }catch(\Exception $e){
            $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);
    }



     public function delete_city(Request $request){
        try{

            DB::table('cities')
            ->where('id', $request->id)->delete();

        $data = [
        'status'=>'success',
        'message'=>'City deleted'
        ];


        }catch(\Exception $e){
            $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);
    }


       public function edit_city(Request $request){
        try{

            DB::table('cities')
            ->where('id', $request->id)
            ->update([
                'name'=>$request->name,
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



      public function save_city(Request $request){
        try{

            DB::table('cities')
            ->insert([
                'name'=>$request->name,
                'province_id'=>$request->province_id
            ]);

        $data = [
        'status'=>'success',
        'message'=>'City saved'
        ];


        }catch(\Exception $e){
            $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);
    }



      public function province_cities(Request $request){
        $title = "Province Cities - Nyuki Tech Digital Platform";
       $cities = DB::table('cities')
       ->where('province_id', $request->id)
       ->orderBy('created', 'desc')
       ->get();
       $province_id = $request->id;
       $province = DB::table('provinces')->where('id', $request->id)->first();
        return view('dashboard.province-cities', compact('title', 'cities', 'province_id', 'province'));
    }


     public function edit_province(Request $request){
        $title = "Edit Province - Nyuki Tech Digital Platform";
        $province = DB::table('provinces')->where('id', $request->id)->first();
        return view('dashboard.edit-province', compact('title', 'province'));
    }

     public function edit_province_now(Request $request){
        try{

            DB::table('provinces')
            ->where('id', $request->id)
            ->update([
                'name'=>$request->name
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




      public function delete_province(Request $request){
        try{

            DB::table('provinces')
            ->where('id', $request->id)->delete();

        $data = [
        'status'=>'success',
        'message'=>'Province deleted'
        ];


        }catch(\Exception $e){
            $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);
    }



      public function view_provinces(Request $request){
        $title = "Provinces - Nyuki Tech Digital Platform";
        $provinces = DB::table('provinces')->orderBy('created', 'desc')->get();
        return view('dashboard.provinces', compact('title', 'provinces'));
    }



      public function save_province(Request $request){
        try{

            DB::table('provinces')
            ->insert([
                'name'=>$request->name
            ]);

        $data = [
        'status'=>'success',
        'message'=>'Province added'
        ];


        }catch(\Exception $e){
            $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);
    }



      public function new_province(Request $request){
        $title = "New Province - Nyuki Tech Digital Platform";
        return view('dashboard.new-province', compact('title'));
    }



private function generate_farmer_number(): string
{
    return 'FRM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
}



    public function verify_otp(Request $request){

        try{

            if($request->otp==session('otp')){

                $result = DB::table('users')
->where('email', session('email'))->first();
if($result){
$data = [
'status'=>'failed',
'message'=>__('Email already exists!')
];
}else{


$user_id =  DB::table('users')
->insertGetId([
'name'=>session('name'),
'gender'=>session('gender'),
'phone'=>session('phone'),
'email'=>session('email'),
'city'=>session('city'),
'address'=>session('address'),
'national_id'=>session('national_id'),
'dob'=>session('dob'),
'role'=>1,
'user_hash'=>md5(session('email')),
'password'=>bcrypt(session('password'))

]);

$farmer_number = $this->generate_farmer_number();

DB::table('farmer_details')
->insert([
'user_id'=>$user_id,
'category'=>session('category'),
'farmer_number'=>$farmer_number,
'payment_method'=>session('payment_method'),
'payment_reference'=>session('payment_reference'),
'cluster_id'=>session('cluster_id'),
'cooperative_id'=>session('cooperative_id'),
'province_id'=>session('province_id')
]);

//clear session data
Session::flush();


                 $data = [
                'status'=>'success',
                'message'=>'Email Verified'
            ];


}


            }else{

                 $data = [
                'status'=>'failed',
                'message'=>'The OTP is incorrect!'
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


      public function save_registration_info(Request $request){

        try{

            // Phone is the primary identifier — always check uniqueness
            $check_phone = DB::table('users')->where('phone', $request->phone)->first();
            if($check_phone){
                return json_encode(['status'=>'failed', 'message'=>__('Phone number already exists!')]);
            }

            // Email uniqueness only when provided
            if(!empty($request->email)){
                $check_email = DB::table('users')->where('email', $request->email)->first();
                if($check_email){
                    return json_encode(['status'=>'failed', 'message'=>__('Email already exists!')]);
                }
            }

            DB::beginTransaction();

            $user_id = DB::table('users')->insertGetId([
                'name'        => $request->name,
                'gender'      => $request->gender,
                'phone'       => $request->phone,
                'email'       => !empty($request->email) ? $request->email : null,
                'city'        => $request->city,
                'address'     => $request->address,
                'national_id' => $request->national_id,
                'dob'         => $request->dob,
                'role'        => 1,
                'active'      => 0,
                'user_hash'   => md5($request->phone . now()),
                'password'    => bcrypt($request->password),
            ]);

            DB::table('farmer_details')->insert([
                'user_id'           => $user_id,
                'category'          => $request->category,
                'farmer_number'     => $this->generate_farmer_number(),
                'payment_method'    => $request->payment_method,
                'payment_reference' => $request->payment_reference,
                'cluster_id'        => !empty($request->cluster_id) ? $request->cluster_id : null,
                'cooperative_id'    => !empty($request->cooperative_id) ? $request->cooperative_id : null,
                'province_id'       => !empty($request->province_id) ? $request->province_id : null,
            ]);

            // Create apiary and link it to this beekeeper
            if(!empty($request->apiary_name)){
                $farm_id = DB::table('farms')->insertGetId([
                    'name'              => $request->apiary_name,
                    'size'              => $request->apiary_size,
                    'city'              => $request->apiary_city,
                    'address'           => $request->apiary_address,
                    'latitude'          => $request->apiary_lat,
                    'longitude'         => $request->apiary_lng,
                    'province_id'       => !empty($request->apiary_province_id) ? $request->apiary_province_id : (!empty($request->province_id) ? $request->province_id : null),
                    'traditional_hives' => (int)($request->traditional_hives ?? 0),
                    'modern_hives'      => (int)($request->modern_hives ?? 0),
                    'connected_hives'   => (int)($request->connected_hives ?? 0),
                ]);

                DB::table('farm_assignments')->insert([
                    'farm_id'       => $farm_id,
                    'farmer_id'     => $user_id,
                    'active'        => 1,
                    'date_assigned' => now()->toDateString(),
                ]);
            }

            DB::commit();

            $data = ['status'=>'success', 'message'=>'success'];

        }catch(\Exception $e){
            DB::rollBack();
            $data = ['status'=>'failed', 'message'=>$e->getMessage()];
        }

        return json_encode($data);

    }



      public function register(){
        $title = "Register - Nyuki Tech Digital Platform";

        $clusters = DB::table('clusters')->orderBy('name', 'asc')->get();
$cooperatives = DB::table('cooperatives')->orderBy('name', 'asc')->get();
$provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

// Partner OTP messages (beekeeper registration no longer uses OTP)
$message_title1 = __("Verify Email Address");
$message_title2 = __("Registration Complete!");
$text1 = __("An OTP has been sent to your email address. Enter it here to complete registration.");
$text2 = __("Your account has been successfully created.");

return view('register', compact('title', 'clusters', 'cooperatives', 'provinces', 'message_title1', 'message_title2', 'text1', 'text2'));

    }




    public function update_user_password(Request $request){
        try{

            DB::table('users')->where('id', $request->id)
            ->update([
            'password'=> bcrypt($request->password)
            ]);

            $data = [
            'status'=>'success',
            'message'=>'Password updated'
            ];

        }catch(\Exception $e){
            $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
            ];
        }

        return json_encode($data);
    }


public function update_user(Request $request){
try{


DB::table('users')
->where('id', $request->id)
->update([
'name'=>$request->name,
'gender'=>$request->gender,
'phone'=>$request->phone,
'email'=>$request->email,
'address'=>$request->address,
'national_id'=>$request->national_id,
'dob'=>$request->dob,
'role'=>$request->role,
'center_id'=>($request->role == 6 ? $request->center_id : null),
]);



//check if photo is being uploaded 
if($request->photo){

//delete old photo 
$old_photo = DB::table('users')->where('id', $request->id)->value('photo');

$photo_path = 'assets/profile-photos/'.$old_photo;

if($old_photo!='' && file_exists($photo_path)==true ){
    unlink($photo_path);
}

$photo=time().rand(1000,1000000).'.'.$request->photo->extension();

//insert photo
DB::update('update users set photo=? where id=? ',[$photo, $request->id ]);
$req=$request->photo->move('assets/profile-photos/', $photo);

}



$data = [
'status'=>'success',
'message'=>__('Changes saved')
];



}catch(\Exception $e){
$data = [
'status'=>'failed',
'message'=>$e->getMessage()
];
}

return json_encode($data);

}



      public function edit_user(Request $request){
        $title = "Edit User - Nyuki Tech Digital Platform";

        $user = DB::table('users')->where('id', $request->id)->first();
        $centers = DB::table('centers')->orderBy('name', 'asc')->get();

        return view('dashboard.edit-user', compact('title', 'user', 'centers'));
    }



public function delete_user(Request $request){

try{

DB::table('users')
->where('id', $request->id)
->delete();

$data = [
'status'=>'success',
'message'=>'User deleted'
];

}catch(\Exception $e){
$data = [
'status'=>'failed',
'message'=>$e->getMessage()
];
}

return json_encode($data);

}



     public function view_users(Request $request){
        $title = "View Users - Nyuki Tech Digital Platform";


       $users = DB::table('users')
    ->where('role', '!=', 1)
    ->where('role', '!=', 7);

// Optional search filter
if ($request->filled('searchq')) {
    $users->where('name', 'like', '%' . $request->searchq . '%');
}

// Order and paginate
$users = $users->orderBy('created', 'desc')
               ->paginate(20);


        return view('dashboard.view-users', compact('title', 'users'));
    }



public function save_user(Request $request){
try{

$result = DB::table('users')
->where('email', $request->email)->first();
if($result){
$data = [
'status'=>'failed',
'message'=>__('Email already exists!')
];
}else{
$password = rand(10000,100000);

$user_id =  DB::table('users')
->insertGetId([
'name'=>$request->name,
'gender'=>$request->gender,
'phone'=>$request->phone,
'email'=>$request->email,
'address'=>$request->address,
'national_id'=>$request->national_id,
'dob'=>$request->dob,
'role'=>$request->role,
'center_id'=>($request->role == 6 ? $request->center_id : null),
'user_hash'=>md5($request->email),
'password'=>bcrypt($password)

]);



//check if photo is being uploaded 
if($request->photo){

$photo=time().rand(1000,1000000).'.'.$request->photo->extension();


//insert photo
DB::update('update users set photo=? where id=? ',[$photo, $user_id ]);
$req=$request->photo->move('assets/profile-photos/', $photo);

}



$details = ['name' => $request->name, 'email' => $request->email, 'password' => $password];
notify_contact(
    $request->email ?? null,
    $request->phone ?? null,
    new NewUser($details),
    "Welcome {$request->name}. Your Nyuki Platform account is ready.\nEmail: {$request->email}\nPassword: {$password}",
    $request->name
);



$data = [
'status'=>'success',
'message'=>__('User registered successfully')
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




      public function new_user(Request $request){
        $title = "New User - Nyuki Tech Digital Platform";
        $centers = DB::table('centers')->orderBy('name', 'asc')->get();
        return view('dashboard.new-user', compact('title', 'centers'));
    }





      public function update_password(Request $request){
    
    try{

        if($request->password){
          DB::table('users')
        ->where('id', session('user_id'))
        ->update([
        'password'=> bcrypt($request->password) 
        ]);  
        }

        $data = [
            'status'=>'success',
            'message'=>__('Changes saved')
        ];

    }catch(\Exception $e){
        $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
        ];
    }    
    
    return json_encode($data);
    }



    public function logout(){
        Session::flush();
        return Redirect::to('/login');
    }

    public function update_profile(Request $request){
    
    try{

        DB::table('users')
        ->where('id', session('user_id'))
        ->update([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'address'=>$request->address,
            'national_id'=>$request->national_id
        ]);


//check if photo is being uploaded 
if($request->photo){

    //delete the old photo first
$result = DB::select('select * from users where id=? ', [ session('user_id') ] );
if(count($result)>0){
foreach($result as $r){
if($r->photo!='' && file_exists('assets/profile-photos/'.$r->photo)){
unlink('assets/profile-photos/'.$r->photo);
}
}
}



$photo=time().rand(1000,1000000).'.'.$request->photo->extension();


//insert photo
DB::update('update users set photo=? where id=? ',[$photo, session('user_id') ]);
$req=$request->photo->move('assets/profile-photos/', $photo);

Session([
'photo'=> $photo  
]);

}


//check if its a  farmer, role 1
if(session('role')==1){
    DB::table('farmer_details')
    ->where('user_id', session('user_id'))
    ->update([
    'province_id'=>$request->province_id,
    'payment_method'=>$request->payment_method,
    'payment_reference'=>$request->payment_reference
    ]);

    DB::table('users')
    ->where('id', session('user_id'))
    ->update([
    'city'=>$request->city
    ]);

    //save new info to session 
Session([
'province_id'=>$request->province_id,
'city_id'=>$request->city,
'payment_method'=>$request->payment_method,
'payment_reference'=>$request->payment_reference
]);


}


//save new info to session 
Session([
'name'=>$request->name,
            'phone'=>$request->phone,
            'address'=>$request->address,
            'national_id'=>$request->national_id
]);


//check if its a partner, role 7
if(session('role')==7){
    DB::table('partner_details')
    ->where('user_id', session('user_id'))
    ->update([
    'organization_name'=>$request->organization_name,
    'country'=>$request->country
    ]);
    //save new info to session 
Session([
'organization_name'=>$request->organization_name,
'country'=>$request->country
]);


}



        $data = [
            'status'=>'success',
            'message'=>__('Changes saved')
        ];

    }catch(\Exception $e){
        $data = [
            'status'=>'failed',
            'message'=>$e->getMessage()
        ];
    }    
    
    return json_encode($data);
    }

    public function profile(){
        $title = "Profile - Nyuki Tech Digital Platform";
        $provinces = DB::table('provinces')->orderBy('name', 'asc')->get();

            $path = storage_path('app/private/countries.json');
    $countries = json_decode(file_get_contents($path), true);

        return view('dashboard.profile', compact('title', 'provinces', 'countries'));
    }

    public function login_now(Request $request){
        try{

        // Support login by email or phone number
        $identifier = $request->email;
        $user = DB::table('users')
            ->where('email', $identifier)
            ->orWhere('phone', $identifier)
            ->first();
        if($user){
            
            if(password_verify($request->password, $user->password)==true){

                //check if account is active 

                if($user->active==1){

                    // Generate and send login OTP
                    $otp = rand(100000, 999999);
                    cache()->put('login_otp_' . $user->id, $otp, now()->addMinutes(10));

                    $details = ['name' => $user->name, 'otp' => $otp];
                    $has_email = !empty($user->email) && filter_var($user->email, FILTER_VALIDATE_EMAIL);
                    $has_phone = !empty($user->phone);

                    if ($has_email && !$has_phone) {
                        Mail::to($user->email)->send(new OTP($details));
                        $channel_sent = 'email';
                        $contact_hint = substr($user->email, 0, 3) . '***@' . substr(strrchr($user->email, '@'), 1);
                    } elseif ($has_phone && !$has_email) {
                        (new \App\Services\Sms())->send_sms($user->phone, "Your Nyuki Platform login OTP is: {$otp}");
                        $channel_sent = 'sms';
                        $contact_hint = substr($user->phone, 0, 4) . '****' . substr($user->phone, -2);
                    } else {
                        notify_contact(
                            $user->email,
                            $user->phone,
                            new OTP($details),
                            "Your Nyuki Platform login OTP is: {$otp}",
                            $user->name
                        );
                        $system_channel = get_notification_channel();
                        $channel_sent = $system_channel === 'sms' ? 'sms' : 'email';
                        $contact_hint = $channel_sent === 'email'
                            ? substr($user->email, 0, 3) . '***@' . substr(strrchr($user->email, '@'), 1)
                            : substr($user->phone, 0, 4) . '****' . substr($user->phone, -2);
                    }

                    $data = [
                        'status' => 'otp_required',
                        'message' => 'OTP sent',
                        'user_id' => $user->id,
                        'channel_sent' => $channel_sent,
                        'contact_hint' => $contact_hint,
                    ];

                }else{

                     $data = [
            'status'=>'failed',
            'message'=>'Your account is not active',
            'role'=>$user->role,
            'photo'=>$user->photo,
            'active'=>$user->active
        ];

                }

              

            }else{
             $data = [
            'status'=>'failed',
            'message'=> __("Wrong email or password")
        ];   
            }

        }else{
        $data = [
            'status'=>'failed',
            'message'=>__("Wrong email or password")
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

    public function login(){
        $title = "Login - Nyuki Tech Digital Platform";

        return view('login', compact('title'));
    }

    public function verify_login_otp(Request $request){
        try{
            $user_id = $request->user_id;
            $cached_otp = cache()->get('login_otp_' . $user_id);

            if(!$cached_otp){
                return json_encode(['status'=>'failed', 'message'=>'OTP has expired. Please login again.']);
            }

            if($request->otp != $cached_otp){
                return json_encode(['status'=>'failed', 'message'=>'The OTP is incorrect!']);
            }

            cache()->forget('login_otp_' . $user_id);

            $user = DB::table('users')->where('id', $user_id)->first();

            if(!$user || $user->active != 1){
                return json_encode(['status'=>'failed', 'message'=>'Account not found or inactive.']);
            }

            Session([
                'user_id'=>$user->id,
                'name'=>$user->name,
                'email'=>$user->email,
                'phone'=>$user->phone,
                'city_id'=>$user->city,
                'address'=>$user->address,
                'role'=>$user->role,
                'logged_in'=>'yes',
                'photo'=>$user->photo,
                'last_login_date'=> now(),
                'national_id'=>$user->national_id
            ]);

            DB::table('users')->where('id', $user->id)->update(['last_login_date'=>now()]);

            if($user->role==1){
                $details = DB::table('farmer_details')->where('user_id', $user->id)->first();
                Session([
                    'province_id'=>$details->province_id,
                    'cluster_id'=>$details->cluster_id,
                    'cooperative_id'=>$details->cooperative_id,
                    'payment_method'=>$details->payment_method,
                    'payment_reference'=>$details->payment_reference
                ]);
            }

            if($user->role==7){
                $details = DB::table('partner_details')->where('user_id', $user->id)->first();
                Session([
                    'organization_name'=>$details->organization_name,
                    'country'=>$details->country
                ]);
            }

            if($user->role==6){
                Session(['center_id'=>$user->center_id]);
            }

            $data = [
                'status'=>'success',
                'message'=>'Login successful',
                'role'=>$user->role,
                'photo'=>$user->photo
            ];

        }catch(\Exception $e){
            $data = ['status'=>'failed', 'message'=>$e->getMessage()];
        }

        return json_encode($data);
    }


     public function dashboard()
{

    $year = request('year', now()->year);
    $collection_year = request('collection_year', now()->year);


    $title = "Dashboard - Nyuki Tech Digital Platform";
    $total_farmers = DB::table('users')->where('role', 1)->count();
    $total_farms = DB::table('farms')->count();
    // Individual hives (registered one-by-one) + bulk counts from apiary registration
    $total_hives = DB::table('hives')->count()
        + (int) DB::table('farms')->sum(DB::raw('traditional_hives + modern_hives + connected_hives'));
    $total_honey = DB::table('honey_collection')->sum('qty');
    $approved_tests = DB::table('honey_tests')->where('status', 'Pass')->count();
    $pending_payments = DB::table('payments')->where('status', 'pending')->count();

    //total payments this month
    $total_payments_this_month = DB::table('payments')
    ->whereMonth('paid_at', Carbon::now()->month)
    ->whereYear('paid_at', Carbon::now()->year)
    ->where('status', 'paid')
    ->sum('amount');

    $pending_payouts = DB::table('payments')
    ->where('status', 'pending')
    ->sum('amount');

    // partners (role 7)
    $total_partners = DB::table('users')->where('role', 7)->count();

    // honey sold domestically (orders with no country_id = DRC orders)
    $honey_sold_domestic = DB::table('order_items as oi')
        ->join('orders as o', 'o.id', '=', 'oi.order_id')
        ->whereNull('o.country_id')
        ->sum('oi.qty');

    // honey exported (orders with a non-DRC country_id)
    $honey_exported = DB::table('order_items as oi')
        ->join('orders as o', 'o.id', '=', 'oi.order_id')
        ->whereNotNull('o.country_id')
        ->sum('oi.qty');

    $totals = [
    'total_farmers'=>$total_farmers,
    'total_farms'=>$total_farms,
    'total_hives'=>$total_hives,
    'total_honey'=>$total_honey,
    'approved_tests'=>$approved_tests,
    'pending_payments'=>$pending_payments,
    'total_payments_this_month'=>$total_payments_this_month,
    'pending_payouts'=>$pending_payouts,
    'total_partners'=>$total_partners,
    'honey_sold_domestic'=>$honey_sold_domestic,
    'honey_exported'=>$honey_exported,
    ];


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


    //recent honey collections
    $recent_collections = DB::table('honey_collection')
->join('farms', 'farms.id', 'honey_collection.farm_id')
->select('honey_collection.*', 'farms.name as farm_name')
->orderBy('honey_collection.created', 'desc')
->limit(5)
->get();

//logistics this week

$this_week_logistics = DB::table('transportations')
    ->leftJoin('farms', 'farms.id', '=', 'transportations.source_farm_id')
    ->leftJoin('transporters', 'transporters.id', '=', 'transportations.transporter_id')
    ->leftJoin('centers as source_center', 'source_center.id', '=', 'transportations.source_center_id')
    ->leftJoin('centers as destination_center', 'destination_center.id', '=', 'transportations.destination_center_id')
    ->whereBetween('transportations.dispatch_date', [
        Carbon::now()->startOfWeek(),
        Carbon::now()->endOfWeek(),
    ])
    ->orderBy('transportations.dispatch_date', 'asc')
    ->select(
        'transportations.*',
        'farms.name as farm_name',
        'transporters.name as transporter_name',
        'source_center.name as source_center_name',
        'destination_center.name as destination_center_name'
    )
    ->get();


    //honey tests
    $test_status = DB::table('honey_tests')
    ->select('status', DB::raw('COUNT(*) as total'))
    ->groupBy('status')
    ->get();

    $test_labels = $test_status->pluck('status');
    $test_values = $test_status->pluck('total');


   $farmers_by_province = DB::table('provinces')
    ->leftJoin('farmer_details', 'farmer_details.province_id', '=', 'provinces.id')
    ->select(
        'provinces.id',
        'provinces.name',
        DB::raw('COUNT(farmer_details.id) as farmers')
    )
    ->groupBy('provinces.id', 'provinces.name')
    ->orderBy('provinces.name', 'asc')
    ->get();

    //users by roles 
    $users_by_roles = DB::table('users')
    ->select('users.role', DB::raw('COUNT(role) as users') )
    ->groupBy('role')
    ->orderBy('role', 'desc')
    ->get();

    foreach($users_by_roles as $u){

        if($u->role==0){
            $u->role = __('Admins');
        }

        if($u->role==1){
            $u->role = __('Beekeepers');
        }

        if($u->role==2){
            $u->role = __('Finance Officers');
        }

        if($u->role==3){
            $u->role = __("Sensitization Agents");
        }

        if($u->role==4){
            $u->role = __("Lab Technicians");
        }

        if($u->role==5){
            $u->role = __("Log Managers");
        }

        if($u->role==6){
            $u->role = __("Cluster/Cooperative Reps");
        }

        if($u->role==7){
            $u->role = __('Partners');
        }

        if($u->role==8){
            $u->role = __('Clients');
        }

    }



    return view('dashboard.dashboard', compact('title', 'totals', 'payment_trends', 'payment_months', 'payment_amounts', 'year', 'collection_months', 'collection_amounts', 'collection_year', 'recent_collections', 'this_week_logistics', 'test_labels', 'test_values', 'farmers_by_province', 'users_by_roles' ));
}





public function get_device_data(){

       // Connect to MongoDB
    $client = new Client("mongodb://Admin:123Afralti@mongoexpress.tungana.tech:27017/Nyuki-Tech?authSource=admin");
    $db = $client->selectDatabase('Nyuki-Tech');
    $collection = $db->selectCollection('sensor_data');

    // Fetch devices
    $devices = $collection->find()->toArray();

    // Fetch the last 100 records (newest first)
    $records = $collection->find(
        [],
        [
            'sort' => ['_id' => -1], // latest first
            'limit' => 100
        ]
    )->toArray();

     // Map only important fields
       // Map only important fields
    $devices = array_map(function($record) {
        return [
            'device' => $record->payload->device ?? null,
            'deviceId' => $record->payload->deviceId ?? null,
            'temperature' => $record->payload->temperature ?? null,
            'humidity' => $record->payload->humidity ?? null,
            'battery_voltage' => $record->payload->batteryVoltage ?? null,
            'battery_percentage' => $record->payload->batteryPercentage ?? null,
            'battery_status' => $record->payload->battery->status ?? null,
            'network_status' => $record->payload->network->status ?? null,
            'signal_strength' => $record->payload->network->signal_strength ?? null,
            'rssi_dbm' => $record->payload->network->rssi_dbm ?? null,
            'csq_rssi' => $record->payload->network->csq_rssi ?? null,
            'csq_quality' => $record->payload->network->csq_quality ?? null,
            'timestamp' => $record->payload->timestamp ?? null,
            'unixTimestamp' => $record->payload->unixTimestamp ?? null,
        ];
    }, $records);

    // Optional: reverse to show oldest first
    //$devices = array_reverse($devices);

    return $devices;

}


 public function forgot_password(){
        $title = "Forgot Password - Nyuki Tech Digital Platform";
        return view('forgot-password', compact('title'));
    }

    public function request_password_reset_link(Request $request){

        try{

        $user = DB::table('users')->where('email', $request->email)->first();
        if($user){
            $link = env('APP_URL') . '/reset-password/' . $user->user_hash;
            $details = ['name' => $user->name, 'link' => $link];

            notify_contact(
                $user->email ?? null,
                $user->phone ?? null,
                new ForgotPassword($details),
                "Hi {$user->name}, reset your Nyuki Platform password here: {$link}",
                $user->name
            );

            $data = [
                'status'=>'success',
                'message'=> __('A password reset link has been sent to your email address.Use it to reset your password')
            ];

        }else{
        $data = [
                'status'=>'failed',
                'message'=> __('Email address does not exist')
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

     public function reset_password(Request $request){
        $title = "Reset Password - Nyuki Tech Digital Platform";
        $user_hash = $request->user_hash;
        return view('reset-password', compact('title', 'user_hash'));
    }


     public function reset_password_now(Request $request){

        try{

        DB::table('users')
        ->where('user_hash', $request->user_hash)
        ->update([
            'password'=>bcrypt($request->password)
        ]);

         $data = [
                'status'=>'success',
                'message'=> __("Password changed successfully.Use your new password to login")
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
