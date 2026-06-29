<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class Pages extends Controller
{
    public function index(){
        $title = "Home - Nyuki Tech Digital Platform";

        return view('index', compact('title'));
    }

    public function coming_soon(){
        $title = "Coming Soon - Nyuki Tech Digital Platform";

        return view('coming-soon', compact('title'));
    }

     public function hives_map(){
        $title = "Hives Map - Nyuki Tech Digital Platform";

        $hives = DB::table('hives')
->join('hive_assignment', 'hive_assignment.hive_id', 'hives.id')
->join('farms', 'farms.id', 'hive_assignment.farm_id')
->orderBy('hives.name', 'asc')
->select('hives.*', 'farms.name as farm_name', 'farms.city', 'farms.address')
->get();

        return view('hives-map', compact('title', 'hives' ));
    }

    public function privacy_policy(){
        $title = "Privacy Policy - Nyuki Tech Digital Platform";

        return view('privacy-policy', compact('title'));
    }

    public function terms(){
        $title = "Terms of Service - Nyuki Tech Digital Platform";

        return view('terms', compact('title'));
    }


}
