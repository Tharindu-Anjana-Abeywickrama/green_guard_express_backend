<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->copySeedImages();

        User::query()->updateOrCreate(
            ['email' => 'admin@greenguard.lk'],
            [
                'name' => 'Green Guard Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'green@gmail.com'],
            [
                'name' => 'green',
                'password' => Hash::make('123'),
                'is_admin' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'green2@gmail.com'],
            [
                'name' => 'green2',
                'password' => Hash::make('123'),
                'is_admin' => true,
            ]
        );

        $settings = [
            'company_name' => 'Green Guard',
            'tagline' => 'Clean Today Live Better Tomorrow',
            'about' => 'Green Guard is a trusted Sri Lankan manufacturer of premium cleaning and hygiene products. We care for your health and our environment, delivering safe, effective solutions for Sri Lankan families.',
            'mission' => 'To provide high-quality, environmentally responsible cleaning and hygiene products that protect families across Sri Lanka.',
            'vision' => 'To become Sri Lanka\'s most trusted household cleaning brand, building a cleaner and healthier nation.',
            'values' => 'Quality, Safety, Sustainability, Trust, Innovation',
            'address' => 'No. 123, Colombo Road, Gampaha, Sri Lanka',
            'phone' => '074 004 2999',
            'phone_landline' => '074 004 2999',
            'email' => 'info@greenguard.lk',
            'website' => 'www.greenguard.lk',
            'whatsapp' => '94740042999',
            'facebook' => 'https://www.facebook.com/p/Green-Guard-Express-Chemical-Products-61563681657925/',
            'instagram' => 'https://www.youtube.com/watch?v=2d3r-MhPgS0',
            'youtube' => 'https://www.youtube.com/watch?v=2d3r-MhPgS0',
            'logo' => 'settings/logo.png',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        $categories = [
            ['name' => 'Hand Wash', 'slug' => 'hand-wash', 'sort_order' => 1],
            ['name' => 'Dish Wash', 'slug' => 'dish-wash', 'sort_order' => 2],
            ['name' => 'Sanitiser', 'slug' => 'sanitiser', 'sort_order' => 3],
            ['name' => 'Fly Killer', 'slug' => 'fly-killer', 'sort_order' => 4],
            ['name' => 'Multipurpose Cleaner', 'slug' => 'multipurpose-cleaner', 'sort_order' => 5],
            ['name' => 'Air Freshener', 'slug' => 'air-freshener', 'sort_order' => 6],
        ];

        foreach ($categories as $cat) {
            Category::query()->updateOrCreate(['slug' => $cat['slug']], $cat + ['is_active' => true]);
        }

        $products = [
            [
                'category' => 'hand-wash',
                'name' => 'Green Guard Hand Wash',
                'slug' => 'green-guard-hand-wash',
                'short_description' => 'Gentle on hands, tough on germs. Natural protection with moisturizing formula.',
                'description' => 'Green Guard Hand Wash provides effective germ protection while keeping your hands soft and moisturized. Our pH balanced formula is safe for the whole family.',
                'benefits' => "Kills 99.9% of germs\npH Balanced formula\nMoisturizing & gentle\nSafe for daily use",
                'directions' => "Wet hands with water\nApply adequate amount\nRub hands together for 20 seconds\nRinse thoroughly",
                'ingredients' => 'Aqua, Sodium Laureth Sulfate, Glycerin, Aloe Vera Extract, Vitamin E, Fragrance',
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
                'short_description' => 'Tough on grease, soft on hands. Sparkling clean dishes every time.',
                'description' => 'Power of lemon formula cuts through grease instantly while being gentle on your hands. Leaves dishes sparkling clean with a fresh lemon fragrance.',
                'benefits' => "Powerful grease cutting\nFresh lemon fragrance\nSoft on hands\nLong lasting foam",
                'directions' => "Add a few drops to wet sponge\nWash dishes thoroughly\nRinse with clean water",
                'ingredients' => 'Anionic Surfactants, Lemon Extract, Glycerin, Aqua, Fragrance',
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
                'description' => 'Anti-bacterial hand sanitiser with aloe vera. Kills 99.9% of germs without water. Quick drying formula with moisturizing properties.',
                'benefits' => "Kills 99.9% germs\nQuick dry formula\nMoisturizing aloe vera\nNo sticky residue",
                'directions' => "Apply to palm\nRub hands together until dry\nNo rinsing required",
                'ingredients' => 'Ethyl Alcohol 70%, Aloe Vera Extract, Glycerin, Aqua',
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
                'description' => 'Fast-acting insecticide spray that eliminates flies, mosquitoes and other flying insects. Long-lasting protection with pleasant fragrance.',
                'benefits' => "Fast action formula\nLong lasting protection\nPleasant fragrance\nSafe for home use",
                'directions' => "Shake well before use\nSpray directly at insects\nVentilate room after use",
                'ingredients' => 'Pyrethrin, Piperonyl Butoxide, Natural Extracts, Propellant',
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
                'description' => 'Green Guard Express is a powerful multipurpose cleaner that tackles dirt, grime and stains on all washable surfaces. 10X concentrated formula for maximum value.',
                'benefits' => "10X concentrated power\nAll surface cleaning\nRemoves tough stains\nEconomical usage",
                'directions' => "Dilute as per instructions\nApply to surface\nWipe clean with cloth",
                'ingredients' => 'Anionic Surfactants, Non-ionic Surfactants, Fragrance, Aqua',
                'price' => 650.00,
                'size' => '500ml',
                'stock' => 150,
                'image' => 'products/express.png',
                'is_featured' => true,
            ],
            // Removed air-freshener sample to keep product list to five items
        ];

        foreach ($products as $productData) {
            $category = Category::query()->where('slug', $productData['category'])->first();
            unset($productData['category']);

            Product::query()->updateOrCreate(
                ['slug' => $productData['slug']],
                array_merge($productData, [
                    'category_id' => $category->id,
                    'is_active' => true,
                    'meta_title' => $productData['name'] . ' | Green Guard',
                    'meta_description' => $productData['short_description'],
                ])
            );
        }
    }

    private function copySeedImages(): void
    {
        $storagePath = storage_path('app/public');
        File::ensureDirectoryExists("{$storagePath}/products");
        File::ensureDirectoryExists("{$storagePath}/settings");
        File::ensureDirectoryExists("{$storagePath}/banners");

        $assetsPath = dirname(base_path()) . '/assets';
        if (! File::isDirectory($assetsPath)) {
            $assetsPath = base_path('../assets');
        }

        $imageMap = [
            'HandWash-a61cc6c2-e9b2-490d-8826-1792dde95592.png' => 'products/hand-wash.png',
            'Dishwash-67c14881-4dc6-41b5-ad42-3ebae381d87e.png' => 'products/dish-wash.png',
            'Sanitiser-2c49bde4-8fbb-4609-812b-b459d3aba62c.png' => 'products/sanitiser.png',
            'Screenshot_2026-08-05_085914-47796f29-fe68-4bd7-bd31-766e5af3a79e.png' => 'products/fly-killer.png',
            'ChatGPT_Image_Aug_5__2026__08_57_51_AM-dc512ef3-0621-4a1e-b590-2d7591ee0a1b.png' => 'products/express.png',
            'AirFreshner-aec9aaf7-87a2-4eba-b50b-85fc0ef6d297.png' => 'products/air-freshener.png',
            'ChatGPT_Image_Aug_5__2026__08_58_03_AM-818c18c1-5f48-4851-9063-5bdac6ec2168.png' => 'settings/logo.png',
            'step_for_wards-e78bc174-24fa-48a9-b68e-4392b5cf15d0.png' => 'banners/hero-1.png',
            'Qulity_and_testing-adfd55cb-04a7-4b85-9c74-c886fd3cb04d.png' => 'banners/quality.png',
            'mad_in_sri_lanka-ca8d78f0-464b-44f2-98e0-f7cf3e0a7bd4.png' => 'banners/made-in-sri-lanka.png',
            'Why_choose_green_gurd_express-74cdbc8b-7c0f-4caa-8c91-2fcf729bc952.png' => 'banners/why-choose.png',
            'Cleaning_solutions-bd2788da-9a60-4e09-872c-c2951039f596.png' => 'banners/products-range.png',
            'We_are_help_to_you-9b1f0a9e-5d19-4acb-b829-f7851c05fde7.png' => 'banners/contact.png',
        ];

        if (File::isDirectory($assetsPath)) {
            foreach (File::files($assetsPath) as $file) {
                $basename = $file->getFilename();
                foreach ($imageMap as $pattern => $dest) {
                    if (Str::contains($basename, Str::before($pattern, '-'))) {
                        File::copy($file->getPathname(), "{$storagePath}/{$dest}");
                        break;
                    }
                }
            }
        }
    }
}
