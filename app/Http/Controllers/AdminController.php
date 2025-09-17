<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function index(){
        $data ['product'] =Product::all();
        $data ['member'] =Member::all();
        $data ['category'] =Category::all();

        return view('Admin.dashboard', $data);
    }


    public function product(){
        $data['product']= Product::orderBy('created_at','desc')->get();
        return view('Admin.product',$data);
    }
    public function category(){
        $data['category']= Category::orderBy('name')->get();
        return view('Admin.category',$data);
    }
    public function member(){
        $data['member']= Member::orderBy('name')->get();
        return view('Admin.member',$data);
    }


}
