<x-app-layout>
    <div class="max-w-xl mx-auto px-4 py-6">
        <h1 class="text-2xl font-semibold mb-6">
            Edit User
        </h1>

        <div class="bg-white dark:bg-gray-900 shadow-md p-6 rounded border border-gray-200 dark:border-gray-700">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                @include('admin.users._form', [
                    'user' => $user,
                    'button' => 'Update'
                ])
            </form>
        </div>
    </div>
</x-app-layout>
