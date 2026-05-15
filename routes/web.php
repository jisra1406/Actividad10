<?php

use Illuminate\Support\Facades\Route;
use App\Factories\RazaFactory;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/prueba-factory', function () {

    $factory = new RazaFactory();

    $raza = $factory->create('brahman');

    return $raza->getNombre();
});