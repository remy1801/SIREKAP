<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
            📝 Notulen Rapat — {{ $meeting->judul }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-6">

        @if(session('success'))
            <div class="p-3 bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-gray-900 shadow rounded p-6 border dark:border-gray-700">

            @if(!$minute)
                <p class="text-gray-600 dark:text-gray-300 mb-4">Belum ada notulen.</p>

                <a href="{{ route('minutes.create', $meeting) }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
                    + Buat Notulen
                </a>
            @else
                <div class="mb-4">
                    <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-gray-200">Ringkasan</h3>
                    <p class="whitespace-pre-line text-gray-700 dark:text-gray-300">{{ $minute->ringkasan }}</p>
                </div>

                <a href="{{ route('minutes.edit', $meeting) }}"
                   class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-black rounded">
                    ✏ Edit Notulen
                </a>
            @endif

        </div>
    </div>
</x-app-layout>
