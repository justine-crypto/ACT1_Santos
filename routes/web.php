<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SystemController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/second', function() {
    return view('second');
});
