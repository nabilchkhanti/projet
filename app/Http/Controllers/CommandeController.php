<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function commander(){
        return view('Commander');
    }
    public function commanderstore(Request $request){
        $fullName=$request->fullName; 
        $email=$request->email; 
        $telephone=$request->telephone; 
        $adresse=$request->adresse; 
        $quantity=$request->quantity; 
        $prix=$request->prix; 
        //validation
        $FormFailds=$request->validate([
             'fullName'=>'required',
             'email'=>'required',
             'telephone'=>'required',
             'adresse'=>'required',
             'quantity'=>'required',
             'prix'=>'required',
        ]);
        Commande::create([
         'fullName'=>$fullName,
         'email'=>$email,
         'telephone'=>$telephone,
         'adresse'=>$adresse,
         'quantity'=>$quantity,
         'prix'=>$prix,
        ]);
        return redirect()->route('products')->with('success','Votre Commande est bien commander');
     }
    }
