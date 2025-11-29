<x-app-layout>

    <div class="p-6 md:p-10 min-h-screen bg-white dark:bg-gray-900 transition">

        <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100 mb-6">
            Dashboard
        </h1>

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

            {{-- Total Rapat --}}
            <div class="p-6 bg-gray-100 dark:bg-gray-800 rounded-xl shadow-sm 
                        border border-gray-200 dark:border-gray-700">
                <p class="text-gray-600 dark:text-gray-300 text-sm">Total Rapat</p>
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                    {{ $totalMeetings }}
                </h2>
            </div>

            {{-- Rapat Bulan Ini --}}
            <div class="p-6 bg-gray-100 dark:bg-gray-800 rounded-xl shadow-sm 
                        border border-gray-200 dark:border-gray-700">
                <p class="text-gray-600 dark:text-gray-300 text-sm">Rapat Bulan Ini</p>
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                    {{ $monthlyMeetings }}
                </h2>
            </div>

            {{-- Quick Actions --}}
            <div class="p-6 bg-gray-100 dark:bg-gray-800 rounded-xl shadow-sm 
                        border border-gray-200 dark:border-gray-700">
                <p class="text-gray-600 dark:text-gray-300 text-sm mb-3">
                    Aksi Cepat
                </p>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('meetings.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
                        + Buat Rapat
                    </a>

                    <a href="{{ route('meetings.index') }}"
                       class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition text-sm 
                              dark:bg-gray-700 dark:text-gray-200">
                        Lihat Semua
                    </a>
                </div>
            </div>

        </div>

        {{-- RAPAT TERBARU --}}
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
            Rapat Terbaru
        </h2>

        <div class="bg-white dark:bg-gray-900 shadow-md rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="overflow-x-auto">

                <table class="min-w-full text-sm table-auto">
                    <thead class="bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                        <tr class="text-left">
                            <th class="px-4 py-3 border-b">Nomor Surat</th>
                            <th class="px-4 py-3 border-b">Judul</th>
                            <th class="px-4 py-3 border-b">Tanggal</th>
                            <th class="px-4 py-3 border-b text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700 dark:text-gray-300">
                        @forelse ($recentMeetings as $m)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                <td class="px-4 py-3 border-b">{{ $m->nomor_surat }}</td>

                                <td class="px-4 py-3 border-b">{{ $m->judul }}</td>

                                <td class="px-4 py-3 border-b">
                                    {{ \Carbon\Carbon::parse($m->tanggal)->translatedFormat('d F Y') }}
                                </td>

                                <td class="px-4 py-3 border-b text-center">
                                    <a href="{{ route('meetings.show', $m->id) }}"
                                       class="text-blue-600 dark:text-blue-400 hover:underline text-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                                    Belum ada rapat terbaru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

</x-app-layout>
