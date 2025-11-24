<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
            ✏ Edit Notulen — {{ $meeting->judul }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-6">

        <form action="{{ route('minutes.update', $meeting) }}" method="POST"
              class="bg-white dark:bg-gray-900 shadow rounded p-6 border dark:border-gray-700">
            @csrf
            @method('PUT')

            <label class="block mb-2 font-semibold">Ringkasan Notulen</label>
            <textarea name="ringkasan" rows="10"
                      class="w-full rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200"
                      required>{{ old('ringkasan', $minute->ringkasan) }}</textarea>

            <button class="mt-4 px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-black rounded">
                Perbarui
            </button>
        </form>

    </div>
</x-app-layout>
