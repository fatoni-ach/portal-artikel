<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\WithFaker;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $tutorial = Category::create(['name' => 'Tutorial', 'slug' => 'tutorial']);
        $teknologi = Category::create(['name' => 'Teknologi', 'slug' => 'teknologi']);
        $berita = Category::create(['name' => 'Berita', 'slug' => 'berita']);

        $jumlahPosts = 20;

        for ($i=0; $i < $jumlahPosts; $i++) { 
            $rand = rand(1,3);
            switch ($rand) {
                case 1:
                    $c = $tutorial;
                    break;
                case 2:
                    $c = $teknologi;
                    break;
                case 3:
                    $c = $berita;
                    break;
                default:
                    $c = $tutorial;
                    break;
            }
            Post::create([
                'category_id' => $c->id,
                'title' => fake()->text(20),
                'slug' => fake()->slug(),
                'content' => fake()->text(100),
            ]);
        }
    }
}
