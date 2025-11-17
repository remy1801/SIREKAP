<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
            📅 Daftar Rapat
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="flex justify-end mb-4">
            <a href="{{ route('meetings.create') }}"
               class="px-4 py-2 rounded text-white bg-blue-600 hover:bg-blue-700 transition">
               + Buat Rapat Baru
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg overflow-hidden">

            <table class="min-w-full text-sm border border-gray-300">
                <thead class="bg-gray-100">
                    <tr class="text-left">
                        <th class="px-4 py-2 border">Nomor Surat</th>
                        <th class="px-4 py-2 border">Judul</th>
                        <th class="px-4 py-2 border">Tanggal</th>
                        <th class="px-4 py-2 border">Tempat</th>
                        <th class="px-4 py-2 border text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($meetings as $meeting)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-2 border">{{ $meeting->nomor_surat }}</td>
                            <td class="px-4 py-2 border">{{ $meeting->judul }}</td>
                            <td class="px-4 py-2 border">{{ $meeting->tanggal }}</td>
                            <td class="px-4 py-2 border">{{ $meeting->tempat }}</td>
                            <td class="px-4 py-2 border text-center space-x-2">

                                <a href="{{ route('meetings.show', $meeting) }}"
                                   class="px-3 py-1 rounded bg-blue-600 text-black hover:bg-blue-700 text-xs">
                                   Detail
                                </a>

                                <a href="{{ route('meetings.edit', $meeting) }}"
                                   class="px-3 py-1 rounded bg-yellow-500 text-black hover:bg-yellow-600 text-xs">
                                   Edit
                                </a>

                                <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Hapus rapat ini?')"
                                            class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700 text-xs">
                                            Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-2 border text-center" colspan="5">Belum ada rapat.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-4">
            {{ $meetings->links() }}
        </div>
    </div>
</x-app-layout>
