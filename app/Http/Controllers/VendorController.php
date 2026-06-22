<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use app\Models\venders;

class VendorController extends Controller
{
    public function signup(){
        return view('vendor/signup');
    }

    public function register(Request $request){
       $request->validate([
        "full_name"=> "required",
        "phone"=>"required |regex: /^[0-9]{10}/ | unique:vendor,phone",
        "email"=>"required | unique:vendor,email",
        "password"=>"required",
        "address"=>"required",
       ]);
       Venders::create([
        "full_name"=>$request->full_name,
        "email"=>$request->email,
        "phone"=>$request->phone,
        "password"=>$request->password,
        "address"=>$request->address,
       ]);
       return redirect('vendor/signup')->with("msg","Registered Successfully");
    }
    public function login(){
        return view('vendor/login');
    }

    public function forget(){
        return view('vendor/forget');
    }

    public function index(){
        return view('vendor/index');
    }

    public function addproduct(){
        return view('vendor/add-product');
    }

    public function viewproduct(){
        return view('vendor/view-product');
    }

    public function editproduct(){
        return view('vendor/edit-product');
    }

    public function orders(){
        return view('vendor/orders');
    }

    public function orderdetail(){
        return view('vendor/order-detail');
    }

    public function users(){
        return view('vendor/users');
    }

    public function profile(){
        return view('vendor/profile');
    }
}
