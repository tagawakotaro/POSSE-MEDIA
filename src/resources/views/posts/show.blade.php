<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            投稿詳細
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-7">
        <div class="mx-auto max-w-2xl px-4">

            @if (session('message'))
                <div class="mb-4 text-sm text-green-600">
                    {{ session('message') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="p-6">

                    <h3 class="text-2xl font-semibold text-gray-800">
                        {{ $post->title }}
                    </h3>

                    <img
                        src="{{ asset('storage/' . $post->image) }}"
                        alt="{{ $post->title }}"
                        class="mt-4 w-full rounded-lg object-cover"
                    >

                    <p class="mt-4 whitespace-pre-line text-sm leading-7 text-gray-700">
                        {{ $post->body }}
                    </p>

                    <p class="mt-6 text-sm text-gray-700">
                        投稿者: {{ $post->user->name }}
                    </p>

                    <h4 class="mt-6 text-2xl font-semibold text-gray-800">
                        コメント
                    </h4>

                    @forelse ($post->comments as $comment)
                        <div class="mt-4 rounded bg-gray-100 p-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-gray-700">
                                {{ $comment->body }}
                            </p>

                            <p class="mt-2 text-xs text-gray-600">
                                投稿者: {{ $comment->user->name }} - {{ $comment->created_at->format('Y/m/d H:i') }}
                            </p>

                            @if (auth()->id() === $comment->user_id)
                                <div class="mt-2 flex items-center gap-3 text-sm">
                                    <a
                                        href="{{ route('comments.edit', $comment) }}"
                                        class="text-blue-500 hover:text-blue-600"
                                    >
                                        編集
                                    </a>

                                    <form
                                        action="{{ route('comments.destroy', $comment) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-red-500 hover:text-red-600"
                                            onclick="return confirm('本当に削除しますか？')"
                                        >
                                            削除
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="mt-4 text-sm text-gray-600">
                            コメントはまだありません。
                        </p>
                    @endforelse

                    <form
                        action="{{ route('comments.store', $post) }}"
                        method="POST"
                        class="mt-4"
                    >
                        @csrf

                        <textarea
                            name="body"
                            rows="4"
                            placeholder="コメントを書く..."
                            class="block w-full rounded-md border-gray-300"
                        >{{ old('body') }}</textarea>

                        @error('body')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                        <div class="mt-3">
                            <button
                                type="submit"
                                class="rounded bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-600"
                            >
                                コメント投稿
                            </button>
                        </div>
                    </form>

                    @if (auth()->id() === $post->user_id)
                        <div class="mt-6 flex items-center gap-3">
                            <a
                                href="{{ route('posts.edit', $post) }}"
                                class="rounded bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-600"
                            >
                                編集
                            </a>

                            <form
                                action="{{ route('posts.destroy', $post) }}"
                                method="POST"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-600"
                                    onclick="return confirm('本当に削除しますか？')"
                                >
                                    削除
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>