<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function showRegister(){
        return view('register');
    }

    public function register(Request $request){

    $request->validate([
        'NamaLengkap'=>'required',
        'username'=>'required',
        'email'=>'required|email|unique:users',
        'password'=>'required|min:5'
    ]);

    User::create([
    'namalengkap'=>$request->NamaLengkap,
    'username'=>$request->username,
    'email'=>$request->email,
    'password'=>Hash::make($request->password),
    'role'=>'user'
]);

    return redirect('/login');
}

    public function showLogin(){
        return view('login');
    }

    public function login(Request $request){

    $request->validate([
        'email'=>'required|email',
        'password'=>'required'
    ]);

    // ADMIN KHUSUS DARI CODING
    if($request->email == 'admin@gmail.com' && $request->password == 'admin123'){
        session([
            'admin' => true,
            'admin_name' => 'Administrator'
        ]);

        return redirect('/admin');
    }

    // LOGIN USER BIASA
    if(Auth::attempt([
        'email'=>$request->email,
        'password'=>$request->password
    ])){
        $request->session()->regenerate();
        return redirect('/gallery');
    }

    return back()->with('error','Email atau Password salah');
}

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }

}