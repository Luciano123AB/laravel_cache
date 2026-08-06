<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Cache::set('name', 'Luciano Eduardo', 10);
    Cache::put('name', 'Luciano Eduardo', Carbon::now()->addSeconds(10));
    // dd(Cache::get('name'));
    dd(Cache::has('name'));

    return view('welcome');
});
