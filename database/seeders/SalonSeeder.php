<?php

namespace Database\Seeders;

use App\Models\Salon;
use App\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SalonSeeder extends Seeder
{
    public function run(): void
    {
        $cities = City::query()
            ->select('id', 'state_id')
            ->get();

        if ($cities->isEmpty()) {
            $this->command->error('No cities found.');
            return;
        }

        $prefixes = [
            'Luna',
            'Rose',
            'Velvet',
            'Bella',
            'Golden',
            'Crystal',
            'Pearl',
            'Royal',
            'Elegant',
            'Moonlight',
            'Dream',
            'Eden',
            'Blossom',
            'Grace',
            'Diamond',
            'Silk',
            'Divine',
            'Aurora',
            'Heavenly',
            'Lovely',
            'Mira',
            'Sapphire',
            'Rosemary',
            'Luxury',
            'Pure',
            'Elite',
            'Pink Pearl',
            'Secret Garden',
            'Star',
            'Sunshine',
            'Fresh',
            'Magic Touch',
            'Forever',
            'Classic',
            'Premium',
            'Ocean',
            'Queen',
            'Perfect',
            'Misty',
            'Heaven',
        ];

        $suffixes = [
            'Beauty Studio',
            'Beauty Salon',
            'Beauty Lounge',
            'Beauty Center',
            'Beauty House',
            'Beauty Spa',
            'Beauty Boutique',
            'Beauty Gallery',
            'Beauty Place',
            'Beauty Clinic',
        ];

        $streets = [
            'Main Street',
            'Rose Street',
            'Garden Avenue',
            'Sunset Boulevard',
            'Golden Street',
            'Pearl Avenue',
            'Central Street',
            'Luna Avenue',
            'Victoria Street',
            'Royal Avenue',
            'Park Street',
            'Flower Street',
            'Green Avenue',
            'Liberty Street',
            'Dream Avenue',
        ];

        $descriptions = [
            [
                'small' => 'Professional beauty services in a relaxing and elegant environment.',
                'description' => 'Our salon provides a wide range of professional beauty services in a comfortable and welcoming atmosphere. Our experienced team is dedicated to helping every client look and feel their best.',
            ],
            [
                'small' => 'A modern beauty salon offering high-quality beauty treatments.',
                'description' => 'We combine modern techniques, quality products, and professional expertise to create a memorable beauty experience. Our goal is to provide excellent service tailored to every client.',
            ],
            [
                'small' => 'Premium beauty care with experienced professionals and modern equipment.',
                'description' => 'From everyday beauty care to special occasion treatments, our skilled specialists are here to deliver exceptional results. We focus on quality, comfort, and customer satisfaction.',
            ],
            [
                'small' => 'Discover a new level of beauty and self-care with our professional team.',
                'description' => 'Our beauty center is built around professional service, attention to detail, and a relaxing atmosphere. We use trusted products and modern techniques to achieve beautiful results.',
            ],
            [
                'small' => 'A stylish beauty destination designed for your comfort and confidence.',
                'description' => 'Experience professional beauty treatments in an elegant and friendly environment. Our team is passionate about beauty and committed to providing personalized services for every customer.',
            ],
        ];

        for ($i = 1; $i <= 500; $i++) {

            $city = $cities->random();

            $prefix = $prefixes[array_rand($prefixes)];
            $suffix = $suffixes[array_rand($suffixes)];

            $name = "{$prefix} {$suffix}";

            // برای جلوگیری از duplicate شدن نام
            $name .= " #{$i}";

            $description = $descriptions[array_rand($descriptions)];

            $street = $streets[array_rand($streets)];
            $buildingNumber = rand(1, 250);

            $address = "{$buildingNumber} {$street}, {$city->id} District";

            Salon::create([
                'name' => $name,

                'city_id' => $city->id,

                'state_id' => $city->state_id,

                'slug' => Str::slug($name),

                'address' => $address,

                'small_desc' => $description['small'],

                'description' => $description['description'],
            ]);
        }

        $this->command->info('500 salons created successfully.');
    }
}
