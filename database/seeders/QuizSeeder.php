<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('quizzes')->insertOrIgnore([
            [
                'title' => 'Varian Marimas Apa yang Mewakili Karaktermu?',
                'slug' => 'karakter-rasa-marimas',
                'category' => 'Kepribadian Rasa',
                'description' => 'Tes kepribadian 5 pertanyaan seputar gaya nongkrong dan mood.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tebak Vibe Rasa Mangga, Jeruk, Cincau, Melon & Anggur',
                'slug' => 'tebak-vibe-varian-rasa',
                'category' => 'Varian Rasa',
                'description' => 'Kenali varian rasa segar yang paling cocok dengan keseharianmu.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}