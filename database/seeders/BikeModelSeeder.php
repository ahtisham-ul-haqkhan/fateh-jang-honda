<?php

namespace Database\Seeders;

use App\Models\BikeModel;
use Illuminate\Database\Seeder;

class BikeModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cb125fImage = file_exists(public_path('images/bikes/cb-125f.webp'))
            ? 'images/bikes/cb-125f.webp'
            : 'images/bikes/cb-150f.webp';

        $models = [
            [
                'name' => 'Honda CD 70',
                'slug' => 'honda-cd-70',
                'engine_cc' => '70cc',
                'price' => 159900,
                'colors' => 'Red, Black, Blue',
                'image' => 'images/bikes/cd-70.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Honda CD 70 Dream',
                'slug' => 'honda-cd-70-dream',
                'engine_cc' => '70cc',
                'price' => 170900,
                'colors' => 'Red, Black, Silver',
                'image' => 'images/bikes/cd-70-dream.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Honda Pridor',
                'slug' => 'honda-pridor',
                'engine_cc' => '100cc',
                'price' => 211900,
                'colors' => 'Red, Black, Blue',
                'image' => 'images/bikes/pridor.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Honda CG 125',
                'slug' => 'honda-cg-125',
                'engine_cc' => '125cc',
                'price' => 238500,
                'colors' => 'Red, Black, Blue',
                'image' => 'images/bikes/cg-125.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Honda CG 125S',
                'slug' => 'honda-cg-125s',
                'engine_cc' => '125cc',
                'price' => 286900,
                'colors' => 'Red, Black',
                'image' => 'images/bikes/cg-125s.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Honda CG 125S Gold',
                'slug' => 'honda-cg-125s-gold',
                'engine_cc' => '125cc',
                'price' => 296900,
                'colors' => 'Red, Black',
                'image' => 'images/bikes/cg-125s-gold.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Honda CB 125F',
                'slug' => 'honda-cb-125f',
                'engine_cc' => '125cc',
                'price' => 396900,
                'colors' => 'Red, Black, Blue',
                'image' => $cb125fImage,
                'is_active' => true,
            ],
            [
                'name' => 'Honda CG 150',
                'slug' => 'honda-cg-150',
                'engine_cc' => '150cc',
                'price' => 449900,
                'colors' => 'Red, Black, Green',
                'image' => 'images/bikes/cg-150.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Honda CB 150F',
                'slug' => 'honda-cb-150f',
                'engine_cc' => '150cc',
                'price' => 499900,
                'colors' => 'Red, Black, Silver, Blue',
                'image' => 'images/bikes/cb-150f.webp',
                'is_active' => true,
            ],
            [
                'name' => 'Honda ICON e:',
                'slug' => 'honda-icon-e',
                'engine_cc' => 'Electric',
                'price' => 419900,
                'colors' => 'Black, White',
                'image' => 'images/bikes/icon-e.webp',
                'is_active' => true,
            ],
        ];

        foreach ($models as $model) {
            BikeModel::withTrashed()->updateOrCreate(
                ['slug' => $model['slug']],
                $model
            );
        }
    }
}
