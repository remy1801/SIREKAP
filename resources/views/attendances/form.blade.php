<x-layouts.blank>

    <div class="min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-xl">

            <div class="bg-white shadow-lg rounded-xl p-6 space-y-6">

                <div>
                    <h2 class="text-2xl font-bold text-gray-800 text-center">
                        Hai {{ $user->nama }}
                    </h2>
                    <p class="text-gray-600 mt-1 text-center">
                        Silakan lakukan absensi untuk rapat berikut:
                    </p>
                </div>

                <!-- Card Meeting -->
                <div class="border rounded-lg p-5 bg-gray-50 text-center">
                    <h3 class="text-xl font-semibold text-gray-800">
                        {{ $meeting->judul }}
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">
                        {{ $meeting->tanggal ?? '' }}
                    </p>
                </div>

                <!-- Form Absensi -->
                <form
                    action="{{ route('attendance.store', $meeting->id) }}"
                    method="POST"
                    onsubmit="disableButton(this)"
                >
                    @csrf
                    <button
                        id="btnHadir"
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Hadir
                    </button>
                </form>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-300 text-green-700 p-3 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('message'))
                    <div class="bg-yellow-100 border border-yellow-300 text-yellow-700 p-3 rounded-lg">
                        {{ session('message') }}
                    </div>
                @endif

            </div>

        </div>
    </div>

    <!-- Script Disable Button -->
    <script>
        function disableButton(form) {
            const btn = document.getElementById('btnHadir');
            btn.disabled = true;
            btn.innerText = "Menyimpan...";
        }
    </script>

</x-layouts.blank>
