<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
            Notulen Rapat — {{ $meeting->judul }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8 space-y-8" x-data="{ showModal:false, modalImage:'' }">

        {{-- SUCCESS --}}
        @if(session('success'))
            <div class="p-3 bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="p-3 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 rounded">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- =======================
             NOTULEN SECTION
        ======================== --}}
        <div class="bg-white dark:bg-gray-900 border dark:border-gray-700 rounded-lg p-6 shadow-sm">

            @if(!$minute)

                <p class="text-gray-600 dark:text-gray-300 mb-4">Belum ada notulen.</p>

                <a href="{{ route('minutes.create', $meeting) }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md transition">
                    Buat Notulen
                </a>

            @else

                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-2">Ringkasan</h3>
                    <p class="whitespace-pre-line leading-relaxed text-gray-700 dark:text-gray-300">
                        {{ $minute->ringkasan }}
                    </p>
                </div>

                <a href="{{ route('minutes.edit', $meeting) }}"
                   class="inline-block px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-yellow-900 rounded-md font-medium transition">
                    Edit Notulen
                </a>

                <a href="{{ route('meetings.notulensi.pdf', $meeting) }}"
                    target="_blank"
                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm
                            rounded-lg hover:bg-red-700 transition">
                    📄 Unduh Notulensi (PDF)
                </a>

            @endif
        </div>


        {{-- =======================
             UPLOAD FOTO SECTION
        ======================== --}}
        <div class="bg-white dark:bg-gray-900 border dark:border-gray-700 rounded-lg p-6 shadow-sm">

            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">
                Upload Dokumentasi Foto
            </h3>

            <form action="{{ route('meetings.photos.store', $meeting->id) }}"
                  method="POST" enctype="multipart/form-data" class="space-y-4">

                @csrf

                <input type="file" name="photos[]" multiple accept="image/*"
                       class="border rounded-lg px-4 py-2 w-full bg-white dark:bg-gray-800 dark:text-gray-200">

                <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                    Upload Foto
                </button>
            </form>

        </div>


        {{-- =======================
             FOTO GRID
        ======================== --}}
        <div class="bg-white dark:bg-gray-900 border dark:border-gray-700 rounded-lg p-6 shadow-sm">

            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">
                Dokumentasi Foto
            </h3>

            @if($meeting->photos->isEmpty())
                <p class="text-gray-500 dark:text-gray-400">Belum ada foto.</p>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach ($meeting->photos as $photo)
                        <div class="bg-gray-50 dark:bg-gray-800 rounded-lg border dark:border-gray-700 p-2 shadow-sm">

                            <img src="{{ asset('storage/' . $photo->filename) }}"
                                 class="w-full h-40 object-cover rounded-md cursor-pointer hover:opacity-80 transition"
                                 @click="modalImage='{{ asset('storage/' . $photo->filename) }}'; showModal=true">

                            <form action="{{ route('meetings.photos.destroy', $photo->id) }}"
                                  method="POST" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button class="w-full bg-red-600 hover:bg-red-700 text-white py-1 rounded-md transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>


        {{-- =======================
             MODAL FOTO
        ======================== --}}
        <div x-show="showModal" x-transition.opacity
             class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-6"
             @click.self="showModal=false">

            <button class="absolute top-5 right-5 text-white text-3xl" @click="showModal=false">&times;</button>

            <img :src="modalImage" class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-lg"
                 x-transition.scale.75>
        </div>

    </div>
</x-app-layout>
