<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
            Detail Rapat
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white shadow-md rounded-lg p-6">

            <h3 class="text-xl font-semibold mb-4">{{ $meeting->judul }}</h3>

            <table class="min-w-full text-sm border border-gray-300">
                <tr><th class="border px-3 py-2 bg-gray-100">Nomor Surat</th><td class="border px-3 py-2">{{ $meeting->nomor_surat }}</td></tr>
                <tr><th class="border px-3 py-2 bg-gray-100">Tanggal</th><td class="border px-3 py-2">{{ $meeting->tanggal }}</td></tr>
                <tr><th class="border px-3 py-2 bg-gray-100">Waktu</th><td class="border px-3 py-2">{{ $meeting->waktu_mulai }}</td></tr>
                <tr><th class="border px-3 py-2 bg-gray-100">Tempat</th><td class="border px-3 py-2">{{ $meeting->tempat }}</td></tr>
                <tr><th class="border px-3 py-2 bg-gray-100">Sifat</th><td class="border px-3 py-2">{{ $meeting->sifat }}</td></tr>
                <tr><th class="border px-3 py-2 bg-gray-100">Lampiran</th><td class="border px-3 py-2">{{ $meeting->lampiran ?? '-' }}</td></tr>
                <tr>
                    <th class="border px-3 py-2 bg-gray-100">Audiences</th>
                    <td class="border px-3 py-2">
                        @if(!empty($meeting->audiences))
                            {{ implode(', ', $meeting->audiences) }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>

            <div class="mt-6 space-x-2">
                <a href="{{ route('meetings.preview', $meeting) }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Preview Undangan</a>

                <a href="{{ route('meetings.pdf', $meeting) }}"
                   class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Export PDF</a>

                <a href="{{ route('meetings.word', $meeting) }}"
                   class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Export Word</a>
            </div>

            <div class="mt-4">
                <a href="{{ route('meetings.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                    Kembali
                </a>
            </div>

        </div>

    </div>
</x-app-layout>
