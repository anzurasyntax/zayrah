<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Vendor;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first vendor to assign categories to
        $vendor = Vendor::first();

        if (!$vendor) {
            $this->command->error('No vendor found! Please run vendor seeder first.');
            return;
        }

        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Latest technology products including smartphones, laptops, gadgets and accessories.',
                'image' => 'categories/electronics.jpg',
                'is_active' => true,
                'status' => 'approved',
                'vendor_id' => $vendor->id,
                'approved_at' => now(),
                'approved_by' => 1
            ],
            [
                'name' => 'Fashion',
                'description' => 'Trendy clothing, shoes, accessories and fashion items for men and women.',
                'image' => 'categories/fashion.jpg',
                'is_active' => true,
                'status' => 'approved',
                'vendor_id' => $vendor->id,
                'approved_at' => now(),
                'approved_by' => 1
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Everything for your home including furniture, decor, kitchen items and garden supplies.',
                'image' => 'categories/home-garden.jpg',
                'is_active' => true,
                'status' => 'approved',
                'vendor_id' => $vendor->id,
                'approved_at' => now(),
                'approved_by' => 1
            ],
            [
                'name' => 'Sports',
                'description' => 'Sports equipment, fitness gear, outdoor activities and athletic wear.',
                'image' => 'categories/sports.jpg',
                'is_active' => true,
                'status' => 'approved',
                'vendor_id' => $vendor->id,
                'approved_at' => now(),
                'approved_by' => 1
            ],
            [
                'name' => 'Books',
                'description' => 'Wide collection of books including fiction, non-fiction, educational and children\'s books.',
                'image' => 'categories/books.jpg',
                'is_active' => true,
                'status' => 'approved',
                'vendor_id' => $vendor->id,
                'approved_at' => now(),
                'approved_by' => 1
            ],
            [
                'name' => 'Toys',
                'description' => 'Fun and educational toys for children of all ages including games and puzzles.',
                'image' => 'categories/toys.jpg',
                'is_active' => true,
                'status' => 'approved',
                'vendor_id' => $vendor->id,
                'approved_at' => now(),
                'approved_by' => 1
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        $this->command->info('Categories seeded successfully!');
    }
}
