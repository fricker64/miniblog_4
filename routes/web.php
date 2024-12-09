<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
require __DIR__.'/auth.php';

// Route::get('/', function () {
//     return view('home');
// })->name('homepage');

Route::get('/', [ForumController::class, 'index'])->name('homepage');
Route::get('/forum/{forum}', [ForumController::class, 'show'])->name('forums.show');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');


Route::get('/login', function(){
    return view('auth.login');
})->name('login');

Route::get('/user/{user}', [DashboardController::class, 'show'])->name('user.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard', [DashboardController::class, 'store'])->name('dashboard.store');
    Route::post('/notifications/read', [NotificationController::class, 'markAllAsRead'])->name('notifications.read');
    Route::post('/notifications/clear', [NotificationController::class, 'clearAll'])->name('notifications.clearAll');
    
    Route::get('/forums/create', [ForumController::class, 'create'])->name('forums.create');
    Route::post('/forums', [ForumController::class, 'store'])->name('forums.store');    

    Route::get('/posts/create/{forum}', [PostController::class, 'create'])->name('posts.create');
    Route::get('/posts/edit/{post}', [PostController::class, 'edit'])->name('posts.edit');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::post('/posts/{post}/like', [PostController::class, 'like'])->name('posts.like');
    Route::put('/posts/update/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    
    Route::get('/comments/edit/{comment}', [CommentController::class, 'edit'])->name('comments.edit');
    Route::get('/comments/{id}', [CommentController::class, 'show'])->name('comments.show');
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::post('/comments/{comment}/like', [CommentController::class, 'like'])->name('comments.like');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');


    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.updateEmail');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
});


//use App\Http\Controllers\UserController;

/************  USER ROUTES *************/
// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::get('/users', [UserController::class, 'index'])->name('users.index');
//     Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
//     Route::post('users', [UserController::class, 'store'])->name('users.store');
//     Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
// });
// Route::middleware('auth', 'role:admin')->group(function () {
    
// });