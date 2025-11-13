<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            [
                'name' => 'Zayrah Vendor',
                'email' => 'vendor@zayrah.com',
                'password' => Hash::make('password'),
                'phone' => '+1234567890',
                'company_name' => 'Zayrah Group of Companies',
                'address' => 'Pakistan',
                'description' => 'Leading e-commerce platform offering premium products and exceptional service.',
                'image' => 'vendors/zayrah-vendor.jpg',
                'is_active' => true,
                'status' => 'approved',
            ],
            [
                'name' => 'Tech Solutions',
                'email' => 'vendor2@techsolutions.com',
                'password' => Hash::make('password'),
                'phone' => '+1234567891',
                'company_name' => 'Tech Solutions Ltd',
                'address' => 'Lahore, Pakistan',
                'description' => 'Your trusted partner for all technology needs and innovative solutions.',
                'image' => 'vendors/tech-solutions.jpg',
                'is_active' => true,
                'status' => 'approved',
            ],
            [
                'name' => 'Fashion Hub',
                'email' => 'vendor3@fashionhub.com',
                'password' => Hash::make('password'),
                'phone' => '+1234567892',
                'company_name' => 'Fashion Hub International',
                'address' => 'Karachi, Pakistan',
                'description' => 'Bringing you the latest in fashion trends and high-quality clothing.',
                'image' => 'vendors/fashion-hub.jpg',
                'is_active' => true,
                'status' => 'approved',
            ],
            [
                'name' => 'Home Essentials',
                'email' => 'vendor4@homeessentials.com',
                'password' => Hash::make('password'),
                'phone' => '+1234567893',
                'company_name' => 'Home Essentials Co.',
                'address' => 'Islamabad, Pakistan',
                'description' => 'Quality home and lifestyle products for modern living.',
                'image' => 'vendors/home-essentials.jpg',
                'is_active' => true,
                'status' => 'approved',
            ],
            [
                'name' => 'Sports World',
                'email' => 'vendor5@sportsworld.com',
                'password' => Hash::make('password'),
                'phone' => '+1234567894',
                'company_name' => 'Sports World Pro',
                'address' => 'Faisalabad, Pakistan',
                'description' => 'Premium sports equipment and accessories for athletes and fitness enthusiasts.',
                'image' => 'vendors/sports-world.jpg',
                'is_active' => true,
                'status' => 'approved',
            ],
        ];

        foreach ($vendors as $vendor) {
            Vendor::updateOrCreate(
                ['email' => $vendor['email']],
                $vendor
            );
        }
    }
}
