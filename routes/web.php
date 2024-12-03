<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/test', function (){
    return view('test');
});

Route::get('/users', [UserController::class, 'index'])->name('users.index');
// I want to name it user.show, however, in the slides the example is 'animals.show',
// thus I've pluralised
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('users', [UserController::class, 'store'])->name('users.store');
Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');