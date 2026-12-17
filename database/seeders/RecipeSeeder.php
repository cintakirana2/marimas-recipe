<?php

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $chefData = [
            'name' => 'Chef Marimas',
            'password' => bcrypt('password123'),
        ];

        // Aktifkan baris di bawah jika kolom 'role' sudah ada di tabel users:
        // $chefData['role'] = 'admin';

        $chef = User::firstOrCreate(
            ['email' => 'chef@marimas.test'],
            $chefData
        );

        $recipes = [
            [
                'title' => 'Es Kelapa KW Jeruk Marimas',
                'slug' => Str::slug('Es Kelapa KW Jeruk Marimas'),
                'description' => 'Minuman segar ala es kelapa muda dengan aroma jeruk manis dan isian selasih yang pas diminum siang hari.',
                'prep_time_minutes' => 10,
                'cook_time_minutes' => 5,
                'servings' => 2,
                'is_published' => true,
                'ingredients' => [
                    ['ingredient_name' => 'Marimas rasa Jeruk', 'amount' => '1 sachet', 'sort_order' => 1],
                    ['ingredient_name' => 'Agar-agar plain (serutan kelapa)', 'amount' => '1/2 bungkus', 'sort_order' => 2],
                    ['ingredient_name' => 'Air matang dingin', 'amount' => '350 ml', 'sort_order' => 3],
                    ['ingredient_name' => 'Biji selasih (rendam air hangat)', 'amount' => '1 sdm', 'sort_order' => 4],
                    ['ingredient_name' => 'Es batu', 'amount' => 'secukupnya', 'sort_order' => 5],
                ],
                'steps' => [
                    ['step_number' => 1, 'instruction' => 'Masak agar-agar plain dengan sedikit air dan gula sesuai selera hingga mendidih, dinginkan lalu serut memanjang seperti daging kelapa muda.'],
                    ['step_number' => 2, 'instruction' => 'Larutkan 1 sachet Marimas rasa Jeruk ke dalam air matang, aduk hingga larut sempurna dan cicipi kemanisannya.'],
                    ['step_number' => 3, 'instruction' => 'Masukkan serutan agar-agar, biji selasih, dan es batu ke dalam gelas saji, lalu tuangkan larutan Marimas Jeruk di atasnya.'],
                ],
            ],
            [
                'title' => 'Puding Mangga Susu Marimas',
                'slug' => Str::slug('Puding Mangga Susu Marimas'),
                'description' => 'Puding kenyal manis-segar perpaduan rasa mangga Marimas dan kelembutan susu cair.',
                'prep_time_minutes' => 10,
                'cook_time_minutes' => 10,
                'servings' => 4,
                'is_published' => true,
                'ingredients' => [
                    ['ingredient_name' => 'Marimas rasa Mangga', 'amount' => '2 sachet', 'sort_order' => 1],
                    ['ingredient_name' => 'Bubuk agar-agar plain', 'amount' => '1 bungkus', 'sort_order' => 2],
                    ['ingredient_name' => 'Susu cair UHT putih', 'amount' => '250 ml', 'sort_order' => 3],
                    ['ingredient_name' => 'Air', 'amount' => '250 ml', 'sort_order' => 4],
                    ['ingredient_name' => 'Gula pasir', 'amount' => '2 sdm', 'sort_order' => 5],
                ],
                'steps' => [
                    ['step_number' => 1, 'instruction' => 'Campurkan bubuk agar-agar, gula pasir, air, dan susu cair di panci, lalu aduk rata sebelum menyalakan kompor.'],
                    ['step_number' => 2, 'instruction' => 'Masak dengan api sedang sambil terus diaduk hingga mendidih, lalu matikan api dan tunggu uap panasnya sedikit berkurang.'],
                    ['step_number' => 3, 'instruction' => 'Masukkan Marimas rasa Mangga, aduk hingga rata, tuang ke cetakan, lalu diamkan di kulkas sampai mengeras sebelum disajikan.'],
                ],
            ],
        ];

        foreach ($recipes as $data) {
            $ingredients = $data['ingredients'];
            $steps = $data['steps'];
            unset($data['ingredients'], $data['steps']);

            $recipe = Recipe::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['user_id' => $chef->id])
            );

            $recipe->ingredients()->delete();
            $recipe->ingredients()->createMany($ingredients);

            $recipe->steps()->delete();
            $recipe->steps()->createMany($steps);
        }
    }
}