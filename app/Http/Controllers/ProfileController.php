<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Product;
use App\Models\Profile;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function profiles(Request $request){
        $profiles=Profile::paginate(10);
        $countUsers=Profile::count();
        $countCommandes=Commande::count();
        $countProducts=Product::count();
        $commandes = Commande::all();

    // Initialiser le coût total
    $totalCost = 0;

    // Calculer la somme des prix totaux de toutes les commandes
    foreach ($commandes as $commande) {
        $totalCost += $commande->total_price;
    }
        return view('profiles',compact('profiles','countUsers','countCommandes','countProducts','totalCost'));
    }
    public function show(Request $request){
        $id=$request->id;
        $profile=Profile::find($id);
        return view('profile',compact('profile'));
    }
    public function create(){
        return view('create');
    }
    public function store(Request $request){
       $username=$request->username; 
       $email=$request->email; 
       $password=$request->password; 
       //validation
       $FormFailds=$request->validate([
            'username'=>'required|min:7|unique:profiles',
            'email'=>'required|unique:profiles|email',
            'password'=>'required|confirmed',
       ]);
    //    $hashedPassword = Hash::make($password);
 

    $motDePasseCrypte = Hash::make($password);
    // dd($motDePasseCrypte);
       //insertion
    //    $FormFailds['password']=Hash::make($request->password);
    //    dd($FormFailds);
    //    Profile::create($FormFailds);
       Profile::create([
        'username'=>$username,
        'email'=>$email,
        'password'=>$motDePasseCrypte,
       ]);
       return redirect()->route('products')->with('success','Votre compte bien cree');
    }
    // public function delet(Profile $profile){
    //     $profile->delete();
    //     return to_route('profiles');
    // }
    public function destory(Request $request)
{       $id=$request->id;
        $profile = Profile::findOrFail($id);
        $profile->delete();
        return redirect()->route('profiles')->with('success', 'Profile deleted successfully');
    
}

public function edit(Request $request){
    $id=$request->id;
    $profile=Profile::find($id);
    return view('edit',compact('profile'));
}
public function update(Request $request){
    $id=$request->id;
    $profile=Profile::find($id);
    dd($profile);
}




}
