<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario de prueba
        $user = \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Crear algunas películas
        $movies = \App\Models\Movie::factory(5)->create();

        // Crear algunos favoritos para el usuario
        foreach ($movies->take(3) as $movie) {
            \App\Models\Favorite::create([
                'user_id' => $user->id,
                'movie_id' => $movie->id
            ]);
        }
    }
}
