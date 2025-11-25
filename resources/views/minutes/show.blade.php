<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
            📝 Notulen Rapat — {{ $meeting->judul }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-6" x-data="{ showModal:false, modalImage:'' }">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="p-3 bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if ($errors->any())
            <div class="p-3 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 rounded mb-4">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white dark:bg-gray-900 shadow rounded p-6 border dark:border-gray-700">

            {{-- =======================
                 BAGIAN NOTULEN
            ======================== --}}
            @if(!$minute)
                <p class="text-gray-600 dark:text-gray-300 mb-4">Belum ada notulen.</p>

                <a href="{{ route('minutes.create', $meeting) }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
                    + Buat Notulen
                </a>
            @else
                <div class="mb-4">
                    <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-gray-200">Ringkasan</h3>
                    <p class="whitespace-pre-line text-gray-700 dark:text-gray-300">
                        {{ $minute->ringkasan }}
                    </p>
                </div>

                <a href="{{ route('minutes.edit', $meeting) }}"
                   class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-black rounded">
                    ✏ Edit Notulen
                </a>
            @endif


            {{-- =======================
                 UPLOAD FOTO
            ======================== --}}
            <h3 class="text-xl font-semibold mt-10 mb-3 text-gray-800 dark:text-gray-200">
                Upload Dokumentasi Foto
            </h3>

            <form action="{{ route('meetings.photos.store', $meeting->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf

                <input type="file"
                       name="photos[]"
                       multiple
                       accept="image/*"
                       class="border p-2 rounded w-full bg-white dark:bg-gray-800 dark:text-gray-200">

                @error('photos')
                    <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
                @error('photos.*')
                    <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror

                <button type="submit"
                        class="mt-3 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
                    Upload Foto
                </button>
            </form>


            {{-- =======================
                 GRID FOTO
            ======================== --}}
            <h3 class="text-xl font-semibold mt-8 text-gray-800 dark:text-gray-200">
                Dokumentasi Foto
            </h3>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-4">
                @forelse ($meeting->photos as $photo)
                    <div class="border rounded p-2 bg-gray-50 dark:bg-gray-800 dark:border-gray-700">

                        <img src="{{ asset('storage/' . $photo->filename) }}"
                             class="w-full h-40 object-cover rounded cursor-pointer hover:opacity-80 transition"
                             @click="modalImage='{{ asset('storage/' . $photo->filename) }}'; showModal=true">

                        <form action="{{ route('meetings.photos.destroy', $photo->id) }}"
                              method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button class="w-full bg-red-600 hover:bg-red-700 text-white p-1 rounded">
                                Hapus
                            </button>
                        </form>

                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400">Belum ada foto.</p>
                @endforelse
            </div>

        </div>


        {{-- =======================
            MODAL FULLSCREEN FOTO
        ======================== --}}
        <div
        x-show="showModal"
        x-transition.opacity
        class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-6"
        @click.self="showModal=false"
    >
        {{-- Tombol Close --}}
        <button
            class="absolute top-5 right-5 text-white text-3xl font-bold"
            @click="showModal=false">&times;</button>

        {{-- Gambar --}}
        <img
            :src="modalImage"
            class="max-w-full max-h-[85vh] object-contain rounded shadow-lg"
            x-transition.scale.75
        >
    </div>


    </div>
</x-app-layout>
