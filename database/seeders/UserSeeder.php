<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['admin', 'customer'] as $role) {
            User::firstOrNew(['email' => "$role@jamspace.test"])
                ->forceFill([
                    'name' => ucfirst($role),
                    'password' => bcrypt('password'),
                    'role' => $role,
                ])->save();
        }
    }
}