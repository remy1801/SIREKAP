<x-app-layout>

    <div class="max-w-5xl mx-auto py-8">

        <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-gray-100">
            Rekap Absensi — {{ $meeting->judul }}
        </h2>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-100 dark:bg-gray-700 border-b dark:border-gray-600">
                        <th class="px-4 py-2 text-left font-semibold text-gray-800 dark:text-gray-200">Nama</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-800 dark:text-gray-200">Jabatan</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-800 dark:text-gray-200">Status</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-800 dark:text-gray-200">Waktu Hadir</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($attendances as $att)
                        <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-2 text-gray-900 dark:text-gray-100">
                                {{ $att->user->nama }}
                            </td>

                            <td class="px-4 py-2 text-gray-700 dark:text-gray-300">
                                {{ $att->user->jabatan ?? '-' }}
                            </td>

                            <td class="px-4 py-2 capitalize text-gray-900 dark:text-gray-100">
                                {{ $att->status }}
                            </td>

                            <td class="px-4 py-2 text-gray-700 dark:text-gray-300">
                                {{ $att->waktu_hadir ? $att->waktu_hadir->format('H:i, d M Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">
                                Belum ada yang melakukan absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="mt-6">
            <a 
                href="{{ route('meetings.index') }}"
                class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 
                       dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-200"
            >
                Kembali
            </a>
        </div>

    </div>

</x-app-layout>
