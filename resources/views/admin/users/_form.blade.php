<div class="space-y-5 text-sm">

    {{-- Nama --}}
    <div>
        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
            Nama
        </label>
        <input type="text"
            name="nama"
            value="{{ old('nama', $user->nama ?? '') }}"
            class="w-full rounded-md border-gray-300 dark:border-gray-600
                   bg-white dark:bg-gray-700
                   text-gray-800 dark:text-gray-100
                   px-3 py-2
                   focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            required>

        @error('nama')
            <p class="text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- NIP --}}
    <div>
        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
            NIP
        </label>
        <input type="text"
            name="nip"
            value="{{ old('nip', $user->nip ?? '') }}"
            class="w-full rounded-md border-gray-300 dark:border-gray-600
                   bg-white dark:bg-gray-700
                   text-gray-800 dark:text-gray-100
                   px-3 py-2
                   focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            required>
    </div>

    {{-- Password --}}
    <div>
        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
            Password
        </label>
        <input type="password"
            name="password"
            class="w-full rounded-md border-gray-300 dark:border-gray-600
                   bg-white dark:bg-gray-700
                   text-gray-800 dark:text-gray-100
                   px-3 py-2">
    </div>

    {{-- Konfirmasi Password --}}
    <div>
        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
            Konfirmasi Password
        </label>
        <input type="password"
            name="password_confirmation"
            class="w-full rounded-md border-gray-300 dark:border-gray-600
                   bg-white dark:bg-gray-700
                   text-gray-800 dark:text-gray-100
                   px-3 py-2">
    </div>

    {{-- Jabatan --}}
    <div>
        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
            Jabatan
        </label>
        <input type="text"
            name="jabatan"
            value="{{ old('jabatan', $user->jabatan ?? '') }}"
            class="w-full rounded-md border-gray-300 dark:border-gray-600
                   bg-white dark:bg-gray-700
                   text-gray-800 dark:text-gray-100
                   px-3 py-2">
    </div>

    {{-- Role --}}
    <div>
        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
            Role
        </label>
        <select name="role_id"
            class="w-full rounded-md border-gray-300 dark:border-gray-600
                   bg-white dark:bg-gray-700
                   text-gray-800 dark:text-gray-100
                   px-3 py-2">
            <option value="">-- Pilih Role --</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}"
                    @selected(old('role_id', $user->role_id ?? '') == $role->id)>
                    {{ ucfirst($role->name) }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Tombol --}}
    <div class="flex justify-end gap-2 pt-6 border-t border-gray-200 dark:border-gray-700">
        <a href="{{ route('admin.users.index') }}"
           class="px-4 py-2 rounded-md border
                  border-gray-300 dark:border-gray-600
                  text-gray-700 dark:text-gray-300
                  hover:bg-gray-100 dark:hover:bg-gray-700">
            Batal
        </a>

        <button type="submit"
            class="px-4 py-2 rounded-md
                   bg-blue-600 text-white
                   hover:bg-blue-700">
            {{ $button }}
        </button>
    </div>

</div>
