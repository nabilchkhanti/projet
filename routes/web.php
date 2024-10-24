<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('navbar');
});
Route::get('/profiles/admin',['\App\Http\Controllers\ProfileController','profiles'])->name('profiles');
Route::get('/products',['\App\Http\Controllers\Controller','productsdata'])->name('products');
Route::get('/profile/{id}',['\App\Http\Controllers\ProfileController','show'])->where('id','\d+')->name('profile.show');
Route::get('/profile/create',['\App\Http\Controllers\ProfileController','create'])->name('profile.create');
Route::post('/profiles/store',['\App\Http\Controllers\ProfileController','store'])->name('store');
Route::get('/loginForm',['\App\Http\Controllers\LoginController','loginForm'])->name('loginForm');
Route::post('/login',['\App\Http\Controllers\LoginController','login'])->name('login');
Route::get('/logout',['\App\Http\Controllers\LoginController','logout'])->name('logout');
// Route::delete('/profiles/{id}',['\App\Http\Controllers\ProfileController','delet'])->name('delet');
Route::delete('/profiles/{id}', ['\App\Http\Controllers\ProfileController','destory'])->name('profile.destroy');
Route::get('/profiles/{id}/edit', ['\App\Http\Controllers\ProfileController','edit'])->name('edit');
Route::put('/profiles/{id}', ['\App\Http\Controllers\ProfileController','update'])->name('update');
Route::get('/products/commander', ['\App\Http\Controllers\CommandeController','commander'])->name('commanderForm');
Route::post('/products', ['\App\Http\Controllers\CommandeController','commanderstore'])->name('commander');
Route::get('/products/test', ['\App\Http\Controllers\ProductController','index'])->name('test');
Route::get('/products/admin/ajouter', ['\App\Http\Controllers\ProductController','create'])->name('AjouterForm');
Route::post('/products/ajouter...', ['\App\Http\Controllers\ProductController','store'])->name('Ajouter');
Route::get('/lizashop/contact', ['\App\Http\Controllers\Controller','contact'])->name('contact');

