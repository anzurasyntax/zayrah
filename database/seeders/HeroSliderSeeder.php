<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HeroSlider;

class HeroSliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample hero sliders
        $sliders = [
            [
                'title' => 'Hot Deals, Cool Styles',
                'subtitle' => 'Only for a Limited Time!',
                'description' => 'Discover amazing products from trusted vendors with unbeatable prices and quality',
                'image' => 'hero_sliders/slide1.jpg',
                'button_text' => 'SHOP NOW',
                'button_link' => '/products',
                'button_text_2' => 'EXPLORE VENDORS',
                'button_link_2' => '/vendors',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Premium Quality Products',
                'subtitle' => 'Curated Just for You',
                'description' => 'Experience the finest selection of products from our verified vendors worldwide',
                'image' => 'hero_sliders/slide2.jpg',
                'button_text' => 'BROWSE CATEGORIES',
                'button_link' => '/categories',
                'button_text_2' => 'VIEW DEALS',
                'button_link_2' => '/products',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Welcome to Zayrah',
                'subtitle' => 'Your Trusted E-commerce Platform',
                'description' => 'Join thousands of satisfied customers who trust us for their shopping needs',
                'image' => 'hero_sliders/slide3.jpg',
                'button_text' => 'GET STARTED',
                'button_link' => '/products',
                'button_text_2' => 'LEARN MORE',
                'button_link_2' => '/categories',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($sliders as $slider) {
            HeroSlider::create($slider);
        }

        $this->command->info('Hero sliders seeded successfully!');
    }
}
