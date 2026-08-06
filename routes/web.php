<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $cache = Cache::remember('name', Carbon::now()->addSeconds(100), function () {
        dump('Cache does not exists!');
        return 'Luciano Eduardo';
    });

    dd($cache);

    return view('welcome');
});
