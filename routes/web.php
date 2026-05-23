<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/users', [UserController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    $name = 'mohammad';

    return view('about', compact('name'));

});