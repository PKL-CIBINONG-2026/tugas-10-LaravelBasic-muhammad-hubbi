<?php

namespace Database\Seeders;

use App\Enum\UserRole;
use App\Models\Post;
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

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Test User', 'password' => 'password', 'role' => UserRole::ADMIN->value],
        );

        User::firstOrCreate(
            ['email' => 'editor@example.com'],
            ['name' => 'Test Editor', 'password' => 'password', 'role' => UserRole::EDITOR->value],
        );
        User::firstOrCreate(
            ['email' => 'reader@example.com'],
            ['name' => 'Test Reader', 'password' => 'password', 'role' => UserRole::READER->value],
        );

        User::factory()->count(5)->has(Post::factory()->count(5))->create();
    }
}
