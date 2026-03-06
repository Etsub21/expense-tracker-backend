<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', function () {
    return redirect('http://localhost:5173');
});

require __DIR__ . '/auth.php';
