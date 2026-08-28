<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('is_admin', false)
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        abort_if($user->is_admin, 403);

        DB::transaction(function () use ($user) {

            $user->comments()->delete();

            $posts = $user->posts()
                ->withTrashed()
                ->get();

            foreach ($posts as $post) {
                $post->comments()->delete();
                $post->forceDelete();
            }

            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('message', 'ユーザーを削除しました！');
    }
}