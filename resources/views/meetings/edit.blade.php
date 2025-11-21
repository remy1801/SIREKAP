<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Edit Rapat
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-900 shadow-md p-6 rounded border border-gray-200 dark:border-gray-700">

            <form action="{{ route('meetings.update', $meeting) }}" method="POST">
                @csrf
                @method('PUT')

                @include('meetings.partials.form', ['meeting' => $meeting])

                <div class="mt-6 flex gap-2">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                        Update
                    </button>
                    <a href="{{ route('meetings.index') }}"
                       class="px-4 py-2 bg-gray-300 dark:bg-gray-700 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-600 transition">
                       Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
