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
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Ensure a default user exists so the sample login works
        \Illuminate\Support\Facades\Hash::info('');
        \App\Models\User::firstOrCreate(
            ['email' => 'Email@Sample.com'],
            [
                'name' => 'Default Sample User',
                'password' => \Illuminate\Support\Facades\Hash::make('Password'),
            ]
        );
    }
}
