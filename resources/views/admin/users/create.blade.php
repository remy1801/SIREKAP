<x-app-layout>
    <div class="max-w-xl mx-auto px-4 py-6">
        <h1 class="text-2xl font-semibold mb-6">
            Tambah User
        </h1>

        <div class="bg-white shadow rounded-lg p-6">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                @include('admin.users._form', [
                    'user' => null,
                    'button' => 'Simpan'
                ])
            </form>
        </div>
    </div>
</x-app-layout>
