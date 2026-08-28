<x-admin-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            管理者一覧
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-lg bg-white shadow">

                <div class="p-6">

                    <table class="w-full">

                        <thead>
                            <tr class="border-b border-gray-300">

                                <th
                                    class="px-6 py-3 text-left font-semibold text-blue-500"
                                >
                                    名前
                                </th>

                                <th
                                    class="px-6 py-3 text-left font-semibold text-blue-500"
                                >
                                    メール
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($admins as $admin)

                                <tr class="border-b border-gray-200">

                                    <td class="px-6 py-5">
                                        {{ $admin->name }}
                                    </td>

                                    <td class="px-6 py-5">
                                        {{ $admin->email }}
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