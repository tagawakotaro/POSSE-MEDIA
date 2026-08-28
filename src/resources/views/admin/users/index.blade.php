<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ユーザー一覧
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if (session('message'))
                <div class="mb-4 text-sm text-green-600">
                    {{ session('message') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="p-6">

                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-300">
                                <th class="px-6 py-3 text-left font-semibold text-blue-500">
                                    名前
                                </th>

                                <th class="px-6 py-3 text-left font-semibold text-blue-500">
                                    メール
                                </th>

                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                                <tr class="border-b border-gray-300">
                                    <td class="px-6 py-5">
                                        {{ $user->name }}
                                    </td>

                                    <td class="px-6 py-5">
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-6 py-5 text-right">
                                        <form
                                            action="{{ route('admin.users.destroy', $user) }}"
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
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </div>
</x-admin-layout>