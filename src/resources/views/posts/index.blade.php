<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            投稿一覧
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-7">
        <div class="mx-auto max-w-4xl px-4">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            @if (session('message'))
                <div class="mb-4 text-sm text-green-600">
                    {{ session('message') }}
                </div>
            @endif

                @foreach ($posts as $post)
                    <div class="overflow-hidden rounded-lg bg-white shadow">

                        <a href="{{ route('posts.show', $post) }}">
                            <div class="p-4">

                                <h3 class="mb-2 text-lg font-semibold text-gray-800">
                                    {{ $post->title }}
                                </h3>

                                <img
                                    src="{{ asset('storage/' . $post->image) }}"
                                    alt="{{ $post->title }}"
                                    class="h-36 w-full object-cover"
                                >

                                <p class="mt-3 text-sm text-gray-600">
                                    {{ $post->user->name }}
                                </p>

                                <p class="mt-2 line-clamp-2 text-sm text-gray-600">
                                    {{ $post->body }}
                                </p>

                            </div>
                        </a>

                        @if (auth()->id() === $post->user_id)
                            <div class="flex justify-end bg-gray-50 p-3">
                                <a
                                    href="{{ route('posts.edit', $post) }}"
                                    class="rounded bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-600"
                                >
                                    編集
                                </a>
                            </div>
                        @endif

                    </div>
                @endforeach

            </div>

        </div>
    </div>
</x-app-layout>