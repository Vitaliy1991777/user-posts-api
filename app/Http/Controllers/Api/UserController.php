<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Получить все активные посты пользователя по его ID.
     */
    public function posts(User $user)
    {
        $posts = $user->posts()
            ->where('status', 'active')
            ->with('user') 
            ->latest()
            ->paginate(10);

        return PostResource::collection($posts);
    }

    /**
     * Получить все посты текущего аутентифицированного пользователя.
     */
    public function myPosts(Request $request)
    {
        $posts = $request->user()->posts()->with('user')->latest()->paginate(10);

        return PostResource::collection($posts);
    }

    /**
     * Получить все комментарии пользователя к активным постам по его ID.
     */
    public function comments(User $user)
    {
        $comments = $user->comments()
            ->whereHasMorph('commentable', [Post::class], function ($query) {
                $query->where('status', 'active');
            })
            ->with('user')
            ->latest()
            ->paginate(10);
            
        return CommentResource::collection($comments);
    }

    /**
     * Получить все комментарии текущего аутентифицированного пользователя.
     */
    public function myComments(Request $request)
    {
        $comments = $request->user()->comments()->with('user')->latest()->paginate(10);

        return CommentResource::collection($comments);
    }
}