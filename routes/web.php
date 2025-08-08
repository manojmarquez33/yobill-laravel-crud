<?php

use App\Http\Controllers\BillController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('bills/index');
});

Route::resource('bills', BillController::class);