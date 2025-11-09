<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;
use App\Models\Writer;

use Carbon\Carbon;
use Faker\Factory as Faker; 

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $dataScience = Category::where('slug', 'data-science')->first();
        $networkSecurity = Category::where('slug', 'network-security')->first();
        $bia = Writer::where('slug', 'bia-mecca-annisa')->first();
        $abi = Writer::where('slug', 'abi-firmansyah')->first();
        // ==================================
        // 1. Artikel Data Science (3 Artikel) 
        Post::create([
            'category_id' => $dataScience->id,
            'writer_id' => $bia->id,
            'title' => 'Apa itu Machine Learning? Beserta Pengertian dan Cara Kerjanya',
            'slug' => 'apa-itu-machine-learning',
            'excerpt' => 'Teknologi machine learning (ML) adalah mesin yang dikembangkan untuk bisa belajar dengan sendirinya tanpa arahan dari penggunanya...', // Dibuat singkat
            'body' => $this->generateDummyBody(),
            'published_at' => Carbon::now()->subDays(1),
        ]);
        
        Post::create([
            'category_id' => $dataScience->id,
            'writer_id' => $bia->id,
            'title' => 'Mengenal Deep Learning Lebih Jelas',
            'slug' => 'mengenal-deep-learning',
            'excerpt' => 'Deep learning merupakan subbidang machine learning yang algoritmanya terinspirasi dari struktur otak...',
            'body' => $this->generateDummyBody(),
            'published_at' => Carbon::now()->subDays(2),
        ]);
        
        Post::create([
            'category_id' => $dataScience->id,
            'writer_id' => $bia->id,
            'title' => 'Natural Language Processing',
            'slug' => 'natural-language-processing',
            'excerpt' => 'Natural Language Processing (NLP) merupakan salah satu cabang ilmu AI yang berfokus pada pengolahan...',
            'body' => $this->generateDummyBody(),
            'published_at' => Carbon::now()->subDays(3),
        ]);

        // ======================================
        // 2. Artikel Network Security (3 Artikel) 
        Post::create([
            'category_id' => $networkSecurity->id,
            'writer_id' => $abi->id,
            'title' => 'Apa itu Network Security?',
            'slug' => 'apa-itu-network-security',
            'excerpt' => 'Keamanan jaringan (network security) terdiri dari kebijakan dan praktik untuk mencegah dan memantau akses yang tidak sah...',
            'body' => $this->generateDummyBody(),
            'published_at' => Carbon::now()->subDays(4),
        ]);

        Post::create([
            'category_id' => $networkSecurity->id,
            'writer_id' => $abi->id,
            'title' => 'Software Security: Perlindungan dari Ancaman Perangkat Lunak',
            'slug' => 'software-security',
            'excerpt' => 'Software security adalah praktik memastikan perangkat lunak aman dari serangan berbahaya...',
            'body' => $this->generateDummyBody(),
            'published_at' => Carbon::now()->subDays(5),
        ]);
        
        Post::create([
            'category_id' => $networkSecurity->id,
            'writer_id' => $abi->id,
            'title' => 'Network Administration dan Tugas Utamanya',
            'slug' => 'network-administration',
            'excerpt' => 'Network Administration mencakup manajemen, pemeliharaan, dan operasi jaringan komputer yang andal...',
            'body' => $this->generateDummyBody(),
            'published_at' => Carbon::now()->subDays(6),
        ]);        
    }
    private function generateDummyBody()
    {
        $faker = \Faker\Factory::create('id_ID'); // Faker bahasa Indonesia
        $body = $faker->paragraphs(5, true); 
        return $body;
    }
}
