<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    public function productsdata(Request $request){
    $search = $request->input('search');
    $data = [
        ['id' => 1,'desc'=>'Smart Watch Serie 7', 'title' => 'Smart Watch Serie 7', 'price' => 200, 'newprice' => 189, 'image' => 'https://www.electrozenata.ma/wp-content/uploads/2023/04/Montre-intelligente-Z55-Ultra-s-rie-8-pour-hommes-et-femmes-montre-intelligente-tanche-fr-quence.jpg_Q90.jpg_.webp'],
        ['id' => 2,'desc'=>'Smart Watch Serie 7', 'title' => 'T-Shirt Chemisier à Manches Longues à col roulé à 100 % Coton Bio', 'price' => 200, 'newprice' => 166, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/50/830832/1.jpg?5965'],
        ['id' => 3, 'desc'=>'Smart Watch Serie 7','title' => 'Smart Watch Serie 7', 'price' => 360, 'newprice' => 260, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/80/991905/1.jpg?6667'],
        ['id' => 4, 'desc'=>'Smart Watch Serie 7','title' => 'Smart Watch Serie 7', 'price' => 120, 'newprice' => 99, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/80/991905/1.jpg?6667'],
        ['id' => 5, 'desc'=>'Smart Watch Serie 7','title' => 'Smart Watch Serie 7', 'price' => 196, 'newprice' => 150, 'image' => 'https://www.electrozenata.ma/wp-content/uploads/2023/04/Montre-intelligente-Z55-Ultra-s-rie-8-pour-hommes-et-femmes-montre-intelligente-tanche-fr-quence.jpg_Q90.jpg_.webp'],
        ['id' => 6,'desc'=>'Smart Watch Serie 7', 'title' => 'Pull Col Haute manche longue - Vert', 'price' => 200, 'newprice' => 179, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/48/344046/1.jpg?2905'],
        ['id' => 7,'desc'=>'Smart Watch Serie 7', 'title' => 'Smart Watch Serie 7', 'price' => 200, 'newprice' => 155, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/80/991905/1.jpg?6667'],
        ['id' => 8, 'desc'=>'Smart Watch Serie 7','title' => 'Smart Watch Serie 7', 'price' => 210, 'newprice' => 140, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/80/991905/1.jpg?6667'],
        ['id' => 9,'desc'=>'Smart Watch Serie 7', 'title' => 'Smart Watch Serie 7', 'price' => 200, 'newprice' => 189, 'image' => 'https://www.electrozenata.ma/wp-content/uploads/2023/04/Montre-intelligente-Z55-Ultra-s-rie-8-pour-hommes-et-femmes-montre-intelligente-tanche-fr-quence.jpg_Q90.jpg_.webp'],
        ['id' => 10,'desc'=>'Smart Watch Serie 7', 'title' => 'T-Shirt Chemisier à Manches Longues à col roulé à 100 % Coton Bio', 'price' => 200, 'newprice' => 166, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/50/830832/1.jpg?5965'],
        ['id' => 11, 'desc'=>'Smart Watch Serie 7','title' => 'Smart Watch Serie 7', 'price' => 360, 'newprice' => 260, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/80/991905/1.jpg?6667'],
        ['id' => 12, 'desc'=>'Smart Watch Serie 7','title' => 'Smart Watch Serie 7', 'price' => 120, 'newprice' => 99, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/80/991905/1.jpg?6667'],
        ['id' => 13, 'desc'=>'Smart Watch Serie 7','title' => 'Smart Watch Serie 7', 'price' => 196, 'newprice' => 150, 'image' => 'https://www.electrozenata.ma/wp-content/uploads/2023/04/Montre-intelligente-Z55-Ultra-s-rie-8-pour-hommes-et-femmes-montre-intelligente-tanche-fr-quence.jpg_Q90.jpg_.webp'],
        ['id' => 14,'desc'=>'Smart Watch Serie 7', 'title' => 'Pull Col Haute manche longue - Vert', 'price' => 200, 'newprice' => 179, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/48/344046/1.jpg?2905'],
        ['id' => 15,'desc'=>'Smart Watch Serie 7', 'title' => 'Smart Watch Serie 7', 'price' => 200, 'newprice' => 155, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/80/991905/1.jpg?6667'],
        ['id' => 16, 'desc'=>'Smart Watch Serie 7','title' => 'Smart Watch Serie 7', 'price' => 210, 'newprice' => 140, 'image' => 'https://ma.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/80/991905/1.jpg?6667'],
    ];

    $filteredData = collect($data)->filter(function ($product) use ($search) {
        return stripos($product['title'], $search) !== false;
    })->all();

        return view('Components.products.products',compact('filteredData'));
    }

    public function contact(){
        return view('Components.navB.contact');
    }
}
