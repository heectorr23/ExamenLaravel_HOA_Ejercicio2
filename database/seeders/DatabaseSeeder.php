<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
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
        // Crear 10 usuarios
        $users = User::factory(10)->create();

        // Crear 30 posts asignados a usuarios aleatorios
        $posts = Post::factory(30)->recycle($users)->create();

        // Crear 100 comentarios asignados a usuarios y posts aleatorios
        Comment::factory(100)
            ->recycle($users)
            ->recycle($posts)
            ->create();
    }
}
