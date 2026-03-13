<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about.about');
});

Route::get('/teas', function () {
    $teas = [
        ['name' => 'Green Tea', 'origin' => 'China', 'flavor' => 'Fresh and grassy', "price" => 10, "id" => 1],
        ['name' => 'Black Tea', 'origin' => 'India', 'flavor' => 'Bold and robust', "price" => 12, "id" => 2],
        ['name' => 'Oolong Tea', 'origin' => 'Taiwan', 'flavor' => 'Floral and complex', "price" => 15, "id" => 3],
    ];
    return view('teas.teas', compact('teas'));
});

Route::get('/teas/{id}', function ($id) {
    $teas = [
        ['name' => 'Green Tea', 'origin' => 'China', 'flavor' => 'Fresh and grassy', "price" => 10, "id" => 1],
        ['name' => 'Black Tea', 'origin' => 'India', 'flavor' => 'Bold and robust', "price" => 12, "id" => 2],
        ['name' => 'Oolong Tea', 'origin' => 'Taiwan', 'flavor' => 'Floral and complex', "price" => 15, "id" => 3],
    ];
    return view('teas.teadetails', [
        'tea' => $teas[$id - 1]
    ]);
});
