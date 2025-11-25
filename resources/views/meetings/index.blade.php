<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
            📅 Daftar Rapat
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="flex justify-end mb-4">
            <a href="{{ route('meetings.create') }}"
               class="px-4 py-2 rounded-md text-white bg-blue-600 hover:bg-blue-700 transition">
               + Buat Rapat Baru
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-gray-900 shadow-md rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">

            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                    <tr class="text-left">
                        <th class="px-4 py-2 border border-gray-300 dark:border-gray-700">Nomor Surat</th>
                        <th class="px-4 py-2 border border-gray-300 dark:border-gray-700">Judul</th>
                        <th class="px-4 py-2 border border-gray-300 dark:border-gray-700">Tanggal</th>
                        <th class="px-4 py-2 border border-gray-300 dark:border-gray-700">Tempat</th>
                        <th class="px-4 py-2 border border-gray-300 dark:border-gray-700 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700 dark:text-gray-300">
                    @forelse($meetings as $meeting)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            <td class="px-4 py-2 border border-gray-300 dark:border-gray-700">{{ $meeting->nomor_surat }}</td>
                            <td class="px-4 py-2 border border-gray-300 dark:border-gray-700">{{ $meeting->judul }}</td>
                            <td class="px-4 py-2 border border-gray-300 dark:border-gray-700">{{ \Carbon\Carbon::parse($meeting->tanggal)->translatedFormat('d F Y') }}</td>
                            <td class="px-4 py-2 border border-gray-300 dark:border-gray-700">{{ $meeting->tempat }}</td>
                            <td class="px-4 py-2 border border-gray-300 dark:border-gray-700 text-center space-x-2">

                                <a href="{{ route('meetings.show', $meeting) }}"
                                   class="px-3 py-1 rounded bg-blue-600 text-white hover:bg-blue-700 text-xs transition">
                                   Detail
                                </a>

                                <a href="{{ route('minutes.show', $meeting) }}"
                                    class="px-3 py-1 rounded bg-purple-600 text-white hover:bg-purple-700 text-xs transition">
                                    Notulen
                                </a>

                                <a href="{{ route('admin.attendance.rekap', $meeting->id) }}"
                                    class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">
                                    Absensi
                                </a>

                                <a href="{{ route('reports.generate', $meeting->id) }}"
                                    class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                    Laporan
                                </a>


                                <a href="{{ route('meetings.edit', $meeting) }}"
                                   class="px-3 py-1 rounded bg-yellow-500 text-black hover:bg-yellow-600 text-xs transition">
                                   Edit
                                </a>

                                <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Hapus rapat ini?')"
                                            class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700 text-xs transition">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-2 border text-center dark:text-gray-300 dark:border-gray-700" colspan="5">
                                Belum ada rapat.
                            </td>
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
