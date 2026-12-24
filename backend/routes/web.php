<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/hr');
});

Route::get('/hr', function () {
    return view('hr');
});
