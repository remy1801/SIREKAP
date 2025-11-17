<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Edit Rapat
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm p-6 rounded">

            <form action="{{ route('meetings.update', $meeting) }}" method="POST">
                @csrf
                @method('PUT')

                @include('meetings.partials.form', ['meeting' => $meeting])

                <div class="mt-4">
                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('meetings.index') }}" class="btn btn-secondary">Kembali</a>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
