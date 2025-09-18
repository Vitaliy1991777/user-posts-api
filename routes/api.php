<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\UserController; 

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- Публичные роуты ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Получение постов и комментариев
Route::apiResource('posts', PostController::class)->only(['index', 'show']);
Route::get('/posts/{post}/comments', [PostController::class, 'comments']); // Все комменты поста
Route::get('/comments/{comment}/replies', [CommentController::class, 'replies']); // Все ответы на коммент


// --- Защищенные роуты (требуют токен) ---
Route::middleware('auth:sanctum')->group(function () {
    // Аутентификация
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Управление постами
    Route::apiResource('posts', PostController::class)->except(['index', 'show']);

    // Управление комментариями
    Route::post('/posts/{post}/comments', [CommentController::class, 'storeForPost']);
    Route::post('/comments/{comment}/replies', [CommentController::class, 'storeForComment']);
    Route::put('/comments/{comment}', [CommentController::class, 'update']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

    // === НОВЫЕ МАРШРУТЫ ДЛЯ ВЫБОРКИ ДАННЫХ ===

    // Данные по конкретному пользователю
    Route::get('/users/{user}/posts', [UserController::class, 'posts']);
    Route::get('/users/{user}/comments', [UserController::class, 'comments']);

    // Данные текущего аутентифицированного пользователя
    Route::get('/user/posts', [UserController::class, 'myPosts']);
    Route::get('/user/comments', [UserController::class, 'myComments']);
});