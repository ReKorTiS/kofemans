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
        // User::factory(10)->create();

        User::factory()->create([
            'firstname' => 'Олег',
            'lastname' => 'Семёнов',
            'patronymic' => 'Ярославович',
            'login' => 'admin',
            'email' => 'test@example.com',
            'password' => 'kofeman',
            'is_admin' => true,
        ]);
    }
}
