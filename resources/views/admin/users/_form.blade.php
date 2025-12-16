<div class="space-y-4">

    {{-- Nama --}}
    <div>
        <label class="block text-sm font-medium mb-1">
            Nama
        </label>
        <input type="text"
               name="nama"
               value="{{ old('nama', $user->nama ?? '') }}"
               class="w-full border rounded px-3 py-2 text-sm focus:ring focus:ring-blue-200"
               required>

        @error('nama')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- NIP --}}
    <div>
        <label class="block text-sm font-medium mb-1">
            NIP
        </label>
        <input type="text"
               name="nip"
               value="{{ old('nip', $user->nip ?? '') }}"
               class="w-full border rounded px-3 py-2 text-sm focus:ring focus:ring-blue-200"
               required>

        @error('nip')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <input
            type="password"
            name="password"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('password')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Konfirmasi Password --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">
            Konfirmasi Password
        </label>
        <input
            type="password"
            name="password_confirmation"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
    </div>


    {{-- Jabatan --}}
    <div>
        <label class="block text-sm font-medium mb-1">
            Jabatan
        </label>
        <input type="text"
               name="jabatan"
               value="{{ old('jabatan', $user->jabatan ?? '') }}"
               class="w-full border rounded px-3 py-2 text-sm focus:ring focus:ring-blue-200"
               required>

        @error('jabatan')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Role --}}
    <div>
        <label class="block text-sm font-medium mb-1">
            Role
        </label>
        <select name="role_id"
                class="w-full border rounded px-3 py-2 text-sm focus:ring focus:ring-blue-200"
                required>
            <option value="">-- Pilih Role --</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}"
                    @selected(old('role_id', $user->role_id ?? '') == $role->id)>
                    {{ ucfirst($role->name) }}
                </option>
            @endforeach
        </select>

        @error('role_id')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tombol --}}
    <div class="flex justify-end gap-2 pt-4">
        <a href="{{ route('admin.users.index') }}"
           class="px-4 py-2 border rounded text-sm">
            Batal
        </a>

        <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
            {{ $button }}
        </button>
    </div>
</div>
