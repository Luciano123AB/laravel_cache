<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    Cache::store('database')->putMany([
        'teste01' => 'Teste',
        'teste02' => 30,
        'name' => 'Luciano Eduardo'
    ], 10);

    dd(Cache::store('database')->many([
        'name',
        'teste02'
    ]));

    return view('welcome');
});
