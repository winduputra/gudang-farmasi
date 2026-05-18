<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'admin@gudang.test',
        ], [
            'name' => 'Admin Gudang',
            'password' => 'password',
            'role' => 'admin_gudang',
        ]);

        User::query()->updateOrCreate([
            'email' => 'operator@gudang.test',
        ], [
            'name' => 'Operator Gudang',
            'password' => 'password',
            'role' => 'operator',
        ]);
    }
}
