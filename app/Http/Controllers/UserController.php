<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function index(){
        return view('Admin.login');
    }
    public function member(){
        return view('login');
    }
    public function auth(Request $request){
        $validate = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($validate)) {
            return redirect()->intended('admin');
            # code...
        }
        return redirect()->back()->with('message', 'Login unsuccess');
    }

    public function  logout(){
        Auth::logout();
        return redirect('/admin/login');
    }

    public function authMember(Request $request){
        $validate = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

    if (Auth::attempt($validate)) {
        return redirect()->intended('/home');
    }
    return redirect()->back()->with('messages', 'Login unsuccessfully');
}

    public function logoutMember(){
        Auth::logout();
        return redirect('/home');
    }
}
