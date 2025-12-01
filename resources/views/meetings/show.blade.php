<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
            Detail Rapat
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white dark:bg-gray-900 shadow-md rounded-lg p-6 border border-gray-200 dark:border-gray-700">

            <h3 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">
                {{ $meeting->judul }}
            </h3>

            <table class="min-w-full text-sm border border-gray-300 dark:border-gray-700 rounded overflow-hidden">
                <tr class="bg-gray-100 dark:bg-gray-800">
                    <th class="border border-gray-300 dark:border-gray-700 px-3 py-2 text-gray-700 dark:text-gray-200">
                        Nomor Surat
                    </th>
                    <td class="border border-gray-300 dark:border-gray-700 px-3 py-2">
                        {{ $meeting->nomor_surat }}
                    </td>
                </tr>

                <tr class="bg-gray-50 dark:bg-gray-900">
                    <th class="border border-gray-300 dark:border-gray-700 px-3 py-2 text-gray-700 dark:text-gray-200">
                        Tanggal
                    </th>
                    <td class="border border-gray-300 dark:border-gray-700 px-3 py-2">
                        {{ \Carbon\Carbon::parse($meeting->tanggal)->translatedFormat('d F Y') }}
                    </td>
                </tr>

                <tr class="bg-gray-100 dark:bg-gray-800">
                    <th class="border border-gray-300 dark:border-gray-700 px-3 py-2 text-gray-700 dark:text-gray-200">
                        Waktu
                    </th>
                    <td class="border border-gray-300 dark:border-gray-700 px-3 py-2">
                        {{ date('H:i', strtotime($meeting->waktu_mulai)) }} WIB s/d Selesai
                    </td>
                </tr>

                <tr class="bg-gray-50 dark:bg-gray-900">
                    <th class="border border-gray-300 dark:border-gray-700 px-3 py-2 text-gray-700 dark:text-gray-200">
                        Tempat
                    </th>
                    <td class="border border-gray-300 dark:border-gray-700 px-3 py-2">
                        {{ $meeting->tempat }}
                    </td>
                </tr>

                <tr class="bg-gray-100 dark:bg-gray-800">
                    <th class="border border-gray-300 dark:border-gray-700 px-3 py-2 text-gray-700 dark:text-gray-200">
                        Sifat
                    </th>
                    <td class="border border-gray-300 dark:border-gray-700 px-3 py-2">
                        {{ $meeting->sifat }}
                    </td>
                </tr>

                <tr class="bg-gray-50 dark:bg-gray-900">
                    <th class="border border-gray-300 dark:border-gray-700 px-3 py-2 text-gray-700 dark:text-gray-200">
                        Lampiran
                    </th>
                    <td class="border border-gray-300 dark:border-gray-700 px-3 py-2">
                        {{ $meeting->lampiran ?? '-' }}
                    </td>
                </tr>

                <tr class="bg-gray-100 dark:bg-gray-800">
                    <th class="border border-gray-300 dark:border-gray-700 px-3 py-2 text-gray-700 dark:text-gray-200">
                        Ditujukan Kepada
                    </th>
                    <td class="border border-gray-300 dark:border-gray-700 px-3 py-2">
                        @if(!empty($meeting->audience))
                            {{ implode(', ', $meeting->audience) }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>

            {{-- ========================= --}}
            {{--     LINK ABSENSI RAPAT    --}}
            {{-- ========================= --}}
            @if($meeting->attendanceLink)
                <div class="card mt-6 p-4 bg-gray-50 dark:bg-gray-800 border rounded">
                    <h4 class="text-lg font-semibold mb-2 text-gray-800 dark:text-gray-200">
                        Link Absensi Rapat
                    </h4>

                    @php
                        $absenUrl = route('attendance.token', $meeting->attendanceLink->token);
                    @endphp

                    <input 
                        type="text" 
                        class="form-control w-full mb-2 p-2 rounded border bg-white dark:bg-gray-900 dark:text-gray-200"
                        value="{{ $absenUrl }}"
                        id="absenLinkInput"
                        readonly
                    >

                    <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition"
                        onclick="copyAbsenLink()">
                        Copy Link Absensi
                    </button>
                </div>

                <script>
                    function copyAbsenLink() {
                        const copyText = document.getElementById("absenLinkInput");
                        navigator.clipboard.writeText(copyText.value)
                            .then(() => alert("Link absensi berhasil disalin!"))
                            .catch(err => console.error("Gagal menyalin:", err));
                    }
                </script>
            @endif

            {{-- ========================= --}}
            {{--       BUTTON AKSI         --}}
            {{-- ========================= --}}
            <div class="mt-6 flex flex-wrap gap-2">
                <a href="{{ route('meetings.preview', $meeting) }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                   Preview Undangan
                </a>

                <a href="{{ route('meetings.pdf', $meeting) }}"
                   class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                   Export PDF
                </a>

                <a href="{{ route('meetings.word', $meeting) }}"
                   class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition">
                   Export Word
                </a>
            </div>

            <div class="mt-4">
                <a href="{{ route('meetings.index') }}"
                   class="px-4 py-2 bg-gray-300 dark:bg-gray-700 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-600 transition">
                    Kembali
                </a>
            </div>

        </div>

    </div>
</x-app-layout>
