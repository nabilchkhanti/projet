<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function loginForm(){
        return view('login');
    }



    public function login(Request $request){
        $email=$request->email;
        $password=$request->password;
          $credentials=['email'=>$email,'password'=>$password];
        //   dd($credentials);
        if(Auth::attempt( $credentials)){
            // $request->session()->regenerate();
            return to_route('products')->with('success','Vous êtes bien connecté ');
        }else{
            return back()->withErrors([
                'email'=>'email ou mot pass incorrect'
            ])->onlyInput('email');
        }
     }
     public function logout(){
        // Session::flash('success', 'Vous êtes bien déconnecté');
        Auth::logout();
        return to_route('products')->with('danger','Vous êtes bien déconnecté');
     }

    
}
