<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class AssignUserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::where('name', 'admin')->first();
        $staff = Role::where('name', 'staff')->first();

        // contoh: set first user as admin
        $firstUser = User::first();
        if ($firstUser) {
            $firstUser->role()->associate($admin);
            $firstUser->save();
        }

        // sisanya jadi staff jika belum ada role
        User::whereNull('role_id')->get()->each(function($u) use ($staff) {
            $u->role()->associate($staff);
            $u->save();
        });
    }
}
