<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Cache::forget('name');

    // $cache = Cache::remember('name', Carbon::now()->addSeconds(100), function () {
    //     dump('Cache does not exists!');
    //     return 'Luciano Eduardo';
    // });
    $cache = Cache::pull('name');

    dd($cache);

    return view('welcome');
});
