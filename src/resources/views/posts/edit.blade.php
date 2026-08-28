<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            編集ページ
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-7">

        <div class="mx-auto max-w-3xl px-4">

            <form
                action="{{ route('posts.update', $post) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PATCH')

                <div class="mb-5">
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $post->title) }}"
                        class="block w-full rounded-md border-gray-300"
                    >

                    @error('title')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-5">

                    <p class="mb-2 text-sm">
                        現在の画像
                    </p>

                    <img
                        src="{{ asset('storage/' . $post->image) }}"
                        alt="{{ $post->title }}"
                        class="mb-3 h-32 w-40 object-cover"
                    >

                    <input
                        type="file"
                        name="image"
                    >

                    @error('image')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="mb-7">
                    <textarea
                        name="body"
                        rows="6"
                        class="block w-full rounded-md border-gray-300"
                    >{{ old('body', $post->body) }}</textarea>

                    @error('body')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex justify-center">
                    <button
                        type="submit"
                        class="w-80 rounded bg-blue-500 py-2 text-white"
                    >
                        登録
                    </button>
                </div>

            </form>

            <form
                action="{{ route('posts.destroy', $post) }}"
                method="POST"
                class="mt-12 flex justify-center"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="w-80 rounded bg-red-500 py-2 text-white"
                    onclick="return confirm('本当に削除しますか？')"
                >
                    削除
                </button>
            </form>

        </div>
    </div>
</x-app-layout>