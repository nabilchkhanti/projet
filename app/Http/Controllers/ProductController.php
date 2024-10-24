<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
       return view('Components.products.test',compact('products'));
    }
    public function create(){
        return view('Components.products.createProducts');
    }
    public function store(Request $request)
    {
        //3la 7asab
        $title=$request->title; 
        $description=$request->description; 
        $prix=$request->prix; 
        $sold_prix=$request->sold_prix; 
        $image=$request->image; 
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required',
            'sold_prix' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20048',
        ]);
            $imagePath = $request->file('image')->store('products', 'public');
            $validatedData['image'] = $imagePath;

       Product::create($validatedData);
       return to_route('products')->with('success','Bien Ajouter');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }


}
