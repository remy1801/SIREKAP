<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\{
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsOnFailure,
    SkipsFailures
};

class UsersImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsOnFailure
{
    use SkipsFailures;

    public function model(array $row)
    {
        $nip = trim((string) $row['nip']);
        $role = Role::where('name', strtolower($row['role']))->first();

        return new User([
            'nip'      => $row['nip'],
            'nama'     => $row['nama'],
            'jabatan'  => $row['jabatan'] ?? null,
            'role_id'  => $role->id,
            'password' => Hash::make($nip), // default password
        ]);
    }

    public function rules(): array
    {
        return [
            '*.nip' => [
                'required',
                'unique:users,nip'
            ],
            '*.nama' => 'required|string|max:100',
            '*.jabatan' => 'nullable|string|max:100',
            '*.role' => [
                'required',
                Rule::in(['admin', 'user']),
            ],
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nip.required' => 'NIP wajib diisi',
            'nip.unique'   => 'NIP sudah terdaftar',
            'nama.required' => 'Nama wajib diisi',
            'role.in'      => 'Role hanya boleh admin atau user',
        ];
    }
}
