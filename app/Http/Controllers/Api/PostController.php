<?php

namespace App\Http\Controllers\Api; 

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;   
use App\Http\Requests\UpdatePostRequest;   
use App\Http\Resources\PostResource;      
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Отображение списка активных постов.
     */
    public function index()
    {
        // Берем только посты со статусом 'active', пагинируем по 10 на страницу
        $posts = Post::query()->where('status', 'active')->latest()->paginate(10);
        
        // Возвращаем коллекцию постов через PostResource
        return PostResource::collection($posts);
    }

    /**
     * Создание нового поста.
     */
    public function store(StorePostRequest $request)
    {
        // Валидация уже прошла в StorePostRequest
        // Создаем пост, привязанный к текущему аутентифицированному пользователю
        $post = $request->user()->posts()->create($request->validated());

        // Возвращаем созданный пост через PostResource со статусом 201 Created
        return new PostResource($post);
    }

    /**
     * Отображение одного поста.
     */
    public function show(Post $post)
    {
        // Проверяем, что пост активен, иначе 404
        if ($post->status !== 'active') {
            abort(404, 'Post not found or not active.');
        }

        // Возвращаем пост через PostResource
        return new PostResource($post);
    }

    /**
     * Обновление поста.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        // Проверяем права пользователя (может ли он обновлять этот пост)
        $this->authorize('update', $post);

        // Валидация уже прошла в UpdatePostRequest
        $post->update($request->validated());
        
        // Возвращаем обновленный пост через PostResource
        return new PostResource($post);
    }

    /**
     * Удаление поста.
     */
    public function destroy(Post $post)
    {
        // Проверяем права пользователя (может ли он удалять этот пост)
        $this->authorize('delete', $post);

        $post->delete();

        // Возвращаем пустой ответ со статусом 204 No Content
        return response()->noContent();
    }
}