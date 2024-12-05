<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ForumController;
use Illuminate\Support\Facades\Route;
require __DIR__.'/auth.php';

// Route::get('/', function () {
//     return view('home');
// })->name('homepage');

Route::get('/', [ForumController::class, 'index'])->name('homepage');
Route::get('/forum/{forum}', [PostController::class, 'index'])->name('forum.posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::post('/posts/{post}', [CommentController::class, 'store'])->name('comments.store');

Route::get('/login', function(){
    return view('auth.login');
})->name('login');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.updateEmail');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




use App\Http\Controllers\UserController;

/************  USER ROUTES *************/

Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('users', [UserController::class, 'store'])->name('users.store');
Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
