<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TagController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::get('/user/{slug}/posts', [PostController::class,'publicListByUser']);


Route::middleware('auth:sanctum')->group(function(){
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::get('/categories/{category}', [CategoryController::class, 'edit']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::get('/posts', [PostController::class,'index']);
    Route::post('/posts', [PostController::class,'store']);
    Route::get('/posts/{post}', [PostController::class,'show']);
    Route::put('/posts/{post}', [PostController::class,'update']);
    Route::delete('/posts/{post}', [PostController::class,'destroy']);
    Route::get('/posts/{post}/download', [PostController::class,'download']);
    Route::get('/me/activity', [PostController::class,'activityLog']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// === AUTO IMPORTED FROM POSTMAN ===
Route::post('/api/login', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/login'); // login
Route::get('/api/posts', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/posts'); // posts
Route::post('/api/posts', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/posts'); // posts
Route::get('/api/posts/3', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/posts/3'); // posts show
Route::put('/api/posts/1', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/posts/1'); // posts update
Route::delete('/api/posts/1', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/posts/1'); // posts delete
Route::get('/api/me/activity', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/me/activity'); // activitylog
Route::get('/api/categories/1', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/categories/1'); // categories
Route::post('/api/categories', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/categories'); // categories store
Route::put('/api/categories/4', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/categories/4'); // category update
Route::post('/api/logout', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/logout'); // logout
Route::get('/api/user/erdem-karapinar/posts', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/user/erdem-karapinar/posts'); // user
Route::post('/api/register', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/register'); // register
Route::get('/api/posts', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/posts'); // search posts
Route::get('/api/posts', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/posts'); // search tag
Route::get('/api/posts', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/posts'); // search date
Route::get('/api/posts', [App\Http\Controllers\ApiController::class, 'handle'])->name('auto.api/posts'); // search category
