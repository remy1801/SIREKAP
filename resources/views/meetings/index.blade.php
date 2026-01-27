@php
    function sortLink($label, $field) {
        $direction = request('direction') === 'asc' ? 'desc' : 'asc';

        if (request('sort') === $field) {
            $direction = request('direction') === 'asc' ? 'desc' : 'asc';
        }

        $url = request()->fullUrlWithQuery([
            'sort' => $field,
            'direction' => $direction
        ]);

        $icon = '';
        if (request('sort') === $field) {
            $icon = request('direction') === 'asc' ? '▲' : '▼';
        }

        return '<a href="'.$url.'" class="flex items-center gap-1 hover:text-blue-600">'
                .$label.' <span class="text-xs">'.$icon.'</span></a>';
    }
@endphp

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

        {{-- Form Pencarian --}}
        <form method="GET" action="{{ route('meetings.index') }}" class="mb-6">
        <div class="flex flex-col md:flex-row items-stretch md:items-center gap-4">

            <!-- Input Pencarian -->
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 dark:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                        fill="none" viewBox="0 0 24 24" 
                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" 
                            d="M21 21l-4.35-4.35m1.1-5.4a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                    </svg>
                </span>

                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full pl-11 pr-4 py-3 rounded-xl border
                        bg-gray-100 border-gray-300 text-gray-800
                        dark:bg-gray-800 dark:border-gray-700
                        dark:text-gray-200 placeholder-gray-400
                        focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                        transition duration-150"
                    placeholder="Cari rapat berdasarkan nomor surat atau judul...">
            </div>

            <!-- Tombol Cari -->
            <button type="submit"
                class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700
                    text-white font-medium shadow transition">
                Cari
            </button>
        </div>
        </form>



        @if(request('search'))
            <div class="mb-3 text-gray-600 dark:text-gray-300">
                Hasil pencarian untuk: <strong>"{{ request('search') }}"</strong>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- TABLE WRAPPER RESPONSIVE --}}
        <div class="bg-white dark:bg-gray-900 shadow-md rounded-lg border border-gray-200 dark:border-gray-700">

            <div class="overflow-x-auto md:overflow-visible">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                        <tr>
                            <th class="px-4 py-3 border-b">{!! sortLink('Nomor Surat', 'nomor_surat') !!}</th>
                            <th class="px-4 py-3 border-b">{!! sortLink('Judul', 'judul') !!}</th>
                            <th class="px-4 py-3 border-b">{!! sortLink('Tanggal', 'tanggal') !!}</th>
                            <th class="px-4 py-3 border-b">{!! sortLink('Tempat', 'tempat') !!}</th>
                            <th class="px-4 py-3 border-b text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700 dark:text-gray-300">
                        @forelse($meetings as $meeting)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                <td class="px-4 py-3 border-b">{{ $meeting->nomor_surat }}</td>
                                <td class="px-4 py-3 border-b">{{ $meeting->judul }}</td>

                                <td class="px-4 py-3 border-b">
                                    {{ \Carbon\Carbon::parse($meeting->tanggal)->translatedFormat('d F Y') }}
                                </td>

                                <td class="px-4 py-3 border-b">{{ $meeting->tempat }}</td>

                                <td class="px-4 py-3 border-b">
                                    <div class="flex items-center justify-center space-x-3">

                                        {{-- DETAIL --}}
                                        <a href="{{ route('meetings.show', $meeting) }}"
                                           class="icon-btn text-blue-600"
                                           data-tip="Detail">
                                            <i data-lucide="file-text" class="icon-14"></i>
                                        </a>

                                        {{-- NOTULEN --}}
                                        <a href="{{ route('minutes.show', $meeting) }}"
                                           class="icon-btn text-purple-600"
                                           data-tip="Notulen">
                                            <i data-lucide="clipboard-list" class="icon-14"></i>
                                        </a>

                                        {{-- ABSENSI --}}
                                        <a href="{{ route('admin.attendance.rekap', $meeting->id) }}"
                                           class="icon-btn text-indigo-600"
                                           data-tip="Absensi">
                                            <i data-lucide="users" class="icon-14"></i>
                                        </a>

                                        {{-- LAPORAN --}}
                                        <a href="{{ route('meetings.report', $meeting->id) }}"
                                           class="icon-btn text-green-600"
                                           data-tip="Laporan">
                                            <i data-lucide="bar-chart-3" class="icon-14"></i>
                                        </a>

                                        {{-- EDIT --}}
                                        <a href="{{ route('meetings.edit', $meeting) }}"
                                           class="icon-btn text-yellow-500"
                                           data-tip="Edit">
                                            <i data-lucide="pencil" class="icon-14"></i>
                                        </a>

                                        {{-- HAPUS --}}
                                        <form action="{{ route('meetings.destroy', $meeting) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="icon-btn text-red-600"
                                                    data-tip="Hapus"
                                                    onclick="return confirm('Hapus rapat ini?')">
                                                <i data-lucide="trash-2" class="icon-14"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-3 border-b text-center" colspan="5">
                                    Belum ada rapat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $meetings->links() }}
        </div>
    </div>

    {{-- Tooltip CSS --}}
    <style>
        .icon-btn {
            position: relative;
            display: inline-flex;
            padding: 3px;
        }
        .icon-btn .tooltip {
            position: absolute;
            bottom: -26px;
            left: 50%;
            transform: translateX(-50%);
            padding: 3px 6px;
            background: #111;
            color: #fff;
            font-size: 10px;
            border-radius: 4px;
            opacity: 0;
            pointer-events: none;
            white-space: nowrap;
            transition: 0.2s ease;
            z-index: 50;
        }
        .icon-btn:hover .tooltip {
            opacity: 1;
        }

        .icon-14 {
            width: 14px;
            height: 14px;
        }
    </style>

    {{-- Tooltip Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.icon-btn').forEach(el => {
                const tip = document.createElement('div');
                tip.className = 'tooltip';
                tip.innerText = el.dataset.tip;
                el.appendChild(tip);
            });
        });
    </script>

    {{-- Lucide --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    <script> lucide.createIcons(); </script>

</x-app-layout>
