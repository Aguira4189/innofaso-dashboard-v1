<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/cartographie', function () {
    return view('cartographie');
});

Route::get('/historique', function () {
    return view('historique');
});

Route::get('/alertes', function () {
    return view('alertes');
});
Route::get('/administration', function () {
    return view('administration');
});