<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@elibrary.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@elibrary.test'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        foreach ([
            ['name' => 'Teknologi', 'description' => 'Kumpulan buku seputar coding, pengembangan software, dan teknologi digital.'],
            ['name' => 'Bisnis', 'description' => 'Buku strategi bisnis, manajemen, dan kewirausahaan.'],
            ['name' => 'Desain', 'description' => 'Referensi desain visual, UI/UX, dan kreativitas.'],
            ['name' => 'Hiburan', 'description' => 'Koleksi novel ringan, cerita fiksi, dan bacaan santai untuk menemani waktu luang.'],
        ] as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                [
                    ...$category,
                    'slug' => Str::slug($category['name']),
                ]
            );
        }

        $this->call(BookSeeder::class);
    }
}
