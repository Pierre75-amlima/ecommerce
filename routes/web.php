<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/shop', function () {
    return view('shop');
});

Route::get('/detail', function () {
    return view('detail');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/verifier', function () {
    return view('verifier');
});

Route::get('/panier', function () {
    return view('panier');
});

Route::get('/verifier', function () {
    return view('verifier');
});

