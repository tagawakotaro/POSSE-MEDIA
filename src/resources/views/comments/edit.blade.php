<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            コメント編集
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-7">
        <div class="mx-auto max-w-2xl px-4">

            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="p-6">

                    <form
                        action="{{ route('comments.update', $comment) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <div>
                            <textarea
                                name="body"
                                rows="6"
                                class="block w-full rounded-md border-gray-300"
                                placeholder="コメントを書く..."
                            >{{ old('body', $comment->body) }}</textarea>

                            @error('body')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="mt-4 flex items-center gap-3">
                            <button
                                type="submit"
                                class="rounded bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-600"
                            >
                                更新
                            </button>

                            <a
                                href="{{ route('posts.show', $comment->post) }}"
                                class="text-sm text-gray-500 hover:text-gray-700"
                            >
                                戻る
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>