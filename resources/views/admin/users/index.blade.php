<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Manajemen User
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">
                    Daftar Pengguna
                </h1>

                <a href="{{ route('admin.users.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    + Tambah User
                </a>
            </div>
            <div class="bg-white rounded-xl dark:bg-gray-800 shadow p-4 mb-6">
                <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" class="flex gap-4 items-center">
                    @csrf

                    <input type="file" name="file" required
                        class="border rounded px-3 py-2 text-sm">

                    <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                        Import Excel
                    </button>
                </form>

                <p class="text-xs text-gray-500 mt-2">
                    * Password default = NIP, user wajib ganti setelah login
                </p>
            </div>

            @if(session('import_errors'))
                <div class="bg-red-50 border border-red-200 rounded p-4 mt-4">
                    <p class="font-semibold text-red-700 mb-2">
                        Beberapa data gagal diimport:
                    </p>
                    <ul class="text-sm text-red-600 list-disc pl-5">
                        @foreach(session('import_errors') as $failure)
                            <li>
                                Baris {{ $failure->row() }}:
                                {{ implode(', ', $failure->errors()) }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">NIP</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Jabatan</th>
                            <th class="px-4 py-3 text-left">Role</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y dark:divide-gray-700">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-3">{{ $user->nip }}</td>
                                <td class="px-4 py-3">{{ $user->nama }}</td>
                                <td class="px-4 py-3">{{ $user->jabatan }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs rounded bg-gray-200 dark:bg-gray-600">
                                        {{ $user->role->display_name ?? $user->role->name }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.users.destroy', $user) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    Data user belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
