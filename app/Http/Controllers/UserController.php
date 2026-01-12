<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->q;
        $roleId = $request->role;

        $roles = Role::all();

        $users = User::with('role')
            ->when($search, fn ($q) =>
                $q->where('nip', 'like', "%$search%")
                  ->orWhere('nama', 'like', "%$search%")
                  ->orWhere('jabatan', 'like', "%$search%")
            )
            ->when($roleId, fn ($q) =>
                $q->where('role_id', $roleId)
            )
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'roles', 'search', 'roleId'));
    }

    public function create()
    {
        return view('admin.users.create', [
            'roles' => Role::all()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nip'      => 'required|unique:users,nip',
            'nama'     => 'required|string|max:100',
            'jabatan'  => 'nullable|string|max:100',
            'role_id'  => 'required|exists:roles,id',
            'password' => 'required|min:6|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user'  => $user,
            'roles' => Role::all(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'nip'      => 'required|unique:users,nip,' . $user->id,
            'nama'     => 'required|string|max:100',
            'jabatan'  => 'nullable|string|max:100',
            'role_id'  => 'required|exists:roles,id',
            'password' => 'nullable|min:6|confirmed',
        ]);

        if ($data['password'] ?? false) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        // Cegah hapus diri sendiri
        if ($user->id === Auth::user()->id) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        // Minimal 1 admin
        if ($user->isAdmin()) {
            $adminCount = User::whereHas('role', fn ($q) =>
                $q->where('name', 'admin')
            )->count();

            if ($adminCount <= 1) {
                return back()->with('error', 'Minimal harus ada satu admin.');
            }
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $import = new UsersImport();
        Excel::import($import, $request->file('file'));

        if ($import->failures()->isNotEmpty()) {
            return back()->with([
                'import_errors' => $import->failures(),
                'warning' => 'Sebagian data gagal diimport.'
            ]);
        }

        return back()->with('success', 'User berhasil diimport.');
    }
}
