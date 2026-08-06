<?php

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $cache = Cache::remember('users', Carbon::now()->addSeconds(100), function () {
        return User::all();
    });

    Cache::store('database')->add('name', 'Luciano Eduardo', Carbon::now()->addSeconds(100));

    dd($cache);

    return view('welcome');
});
