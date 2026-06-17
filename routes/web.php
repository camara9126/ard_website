<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.index');
});

Route::get('/home', function () {
    return view('home.index');
})->name('index');

Route::get('/boutique', function () {

    $response = file_get_contents('https://ard.ofoodsn.com/api/unites');
    $unites = json_decode($response, true);

    return view('home.boutique', compact('unites'));
})->name('boutique');


Route::get('/produits/{id}', function($id) {
    $response = Http::get("http://ard.ofoodsn.com/api/produits/$id");
    $produits = $response->json();

    return view('home.produit', compact('produits'));

})->name('produits/{id}');


Route::get('/service', function () {
    return view('home.service');
})->name('service');

Route::get('/gallery', function () {
    return view('home.gallery');
})->name('gallery');

Route::get('/events', function () {
    return view('home.events');
})->name('events');

Route::get('/donation', function () {
    return view('home.donation');
})->name('donation');

Route::get('/contact', function () {
    return view('home.contact');
})->name('contact');

Route::get('/causes', function () {
    return view('home.causes');
})->name('causes');

Route::get('/blog', function () {
    return view('home.blog');
})->name('blog');

Route::get('/about', function () {
    return view('home.about');
})->name('about');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
