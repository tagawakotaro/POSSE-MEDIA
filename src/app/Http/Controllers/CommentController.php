<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post)
    {
        $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $request->body,
        ]);

        return redirect()
            ->route('posts.show', $post)
            ->with('message', 'コメントを投稿しました！');
    }

    public function edit(Comment $comment)
    {
        abort_unless(auth()->id() === $comment->user_id, 403);

        return view('comments.edit', compact('comment'));
    }

    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        abort_unless(auth()->id() === $comment->user_id, 403);

        $comment->update([
            'body' => $request->body,
        ]);

        return redirect()
            ->route('posts.show', $comment->post)
            ->with('message', 'コメントを更新しました！');
    }

    public function destroy(Comment $comment)
    {
        abort_unless(auth()->id() === $comment->user_id, 403);

        $post = $comment->post;

        $comment->delete();

        return redirect()
            ->route('posts.show', $post)
            ->with('message', 'コメントを削除しました！');
    }
}