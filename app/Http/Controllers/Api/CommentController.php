<?php

namespace App\Http\Controllers\Api; 

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest; 
use App\Http\Resources\CommentResource;   
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    /**
     * Создание комментария для поста.
     */
    public function storeForPost(StoreCommentRequest $request, Post $post)
    {
        $bodyText = $request->input('body');

        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $bodyText,
        ]);

        return new CommentResource($comment);
    }


    /**
     * Создание ответа на комментарий.
     */
    public function storeForComment(StoreCommentRequest $request, Comment $comment)
    {
        $reply = $comment->replies()->create([
            'user_id' => $request->user()->id,
            'body' => $request->validated('body'),
        ]);

        return new CommentResource($reply);
    }

    /**
     * Обновление комментария.
     */
    public function update(StoreCommentRequest $request, Comment $comment) 
    {
        $this->authorize('update', $comment);

        $comment->update($request->validated());

        return new CommentResource($comment);
    }

    /**
     * Удаление комментария.
     */
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return response()->noContent();
    }
}