<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class SampleProductsSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'hand-wash',
                'name' => 'Green Guard Hand Wash',
                'slug' => 'green-guard-hand-wash',
                'short_description' => 'Gentle on hands, tough on germs.',
                'description' => 'Green Guard Hand Wash provides effective germ protection while keeping your hands soft and moisturized.',
                'price' => 450.00,
                'size' => '500ml',
                'stock' => 200,
                'image' => 'products/hand-wash.png',
                'is_featured' => true,
            ],
            [
                'category' => 'dish-wash',
                'name' => 'Green Guard Dish Wash',
                'slug' => 'green-guard-dish-wash',
                'short_description' => 'Tough on grease, soft on hands.',
                'description' => 'Power of lemon formula cuts through grease instantly while being gentle on your hands.',
                'price' => 380.00,
                'size' => '700ml',
                'stock' => 250,
                'image' => 'products/dish-wash.png',
                'is_featured' => true,
            ],
            [
                'category' => 'sanitiser',
                'name' => 'Green Guard Sanitiser',
                'slug' => 'green-guard-sanitiser',
                'short_description' => 'Protects from 99.9% germs. Quick dry, no sticky feel.',
                'description' => 'Anti-bacterial hand sanitiser with aloe vera. Kills 99.9% of germs without water.',
                'price' => 520.00,
                'size' => '500ml',
                'stock' => 180,
                'image' => 'products/sanitiser.png',
                'is_featured' => true,
            ],
            [
                'category' => 'fly-killer',
                'name' => 'Green Guard Fly Killer Spray',
                'slug' => 'green-guard-fly-killer-spray',
                'short_description' => 'Kills flies, mosquitoes and flying insects instantly.',
                'description' => 'Fast-acting insecticide spray that eliminates flies, mosquitoes and other flying insects.',
                'price' => 1850.00,
                'size' => '500ml',
                'stock' => 120,
                'image' => 'products/fly-killer.png',
                'is_featured' => true,
            ],
            [
                'category' => 'multipurpose-cleaner',
                'name' => 'Green Guard Express',
                'slug' => 'green-guard-express',
                'short_description' => '10X concentrated multipurpose cleaner for all surfaces.',
                'description' => 'Powerful multipurpose cleaner that tackles dirt, grime and stains on all washable surfaces.',
                'price' => 650.00,
                'size' => '500ml',
                'stock' => 150,
                'image' => 'products/express.png',
                'is_featured' => true,
            ],
        ];

        foreach ($products as $data) {
            $category = Category::query()->where('slug', $data['category'])->first();
            if (! $category) {
                continue;
            }

            $attrs = $data;
            unset($attrs['category']);

            Product::query()->updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($attrs, [
                    'category_id' => $category->id,
                    'is_active' => true,
                    'meta_title' => $data['name'] . ' | Green Guard',
                    'meta_description' => $data['short_description'],
                ])
            );
        }
    }
}
