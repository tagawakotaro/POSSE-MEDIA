<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\UpdatePostRequest;

class PostController extends Controller
{
    public function create()
    {
        $draft = session('post_draft');

        return view('posts.create', compact('draft'));
    }

    public function store(StorePostRequest $request)
    {
        $imagePath = $request->file('image')
            ->store('posts', 'public');

        $request->user()
            ->posts()
            ->create([
                'title' => $request->title,
                'body' => $request->body,
                'image' => $imagePath,
            ]);

        $request->session()->forget('post_draft');

        return redirect()
            ->route('posts.create')
            ->with('message', '記事を投稿しました！');
    }

    public function draft(Request $request)
    {
        $request->session()->put('post_draft', [
            'title' => $request->title,
            'body' => $request->body,
        ]);

        return redirect()
            ->route('posts.create')
            ->with('message', '下書きを保存しました！');
    }

    public function index()
        {
            $posts = Post::with('user')
                ->latest()
                ->get();

            return view('posts.index', compact('posts'));
        }

    public function show(Post $post)
        {
            $post->load([
                'user',
                'comments.user',
            ]);

            return view('posts.show', compact('post'));
        }

    public function edit(Post $post)
        {
            abort_unless(auth()->id() === $post->user_id, 403);

            return view('posts.edit', compact('post'));
        }

    public function update(UpdatePostRequest $request, Post $post)
        {
            abort_unless(auth()->id() === $post->user_id, 403);

            $post->title = $request->title;
            $post->body = $request->body;

            if ($request->hasFile('image')) {
                $post->image = $request->file('image')
                    ->store('posts', 'public');
            }

            $post->save();

            return redirect()
                ->route('posts.show', $post)
                ->with('message', '記事を更新しました！');
        }

    public function destroy(Post $post)
        {
            abort_unless(auth()->id() === $post->user_id, 403);

            $post->delete();

            return redirect()
                ->route('posts.index')
                ->with('message', '記事を削除しました！');
        }
}