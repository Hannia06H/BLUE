<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Article;
use App\Models\Image;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Crear 5 usuarios
        $users = User::factory(5)->create();

        // Para cada usuario, crear 4 artículos
        $users->each(function ($user) {
            $articles = Article::factory(4)->create([
                'user_id' => $user->id
            ]);

            // Para cada artículo, crear exactamente 4 imágenes
            $articles->each(function ($article) {
                Image::factory(4)->create([
                    'imageable_id' => $article->id,
                    'imageable_type' => Article::class,
                    'url' => 'https://picsum.photos/800/600?random='.$article->id
                ]);
            });
        });
    }
}