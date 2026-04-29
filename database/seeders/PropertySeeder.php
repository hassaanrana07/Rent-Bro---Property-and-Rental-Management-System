<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $manager = User::whereHas('role', function ($q) {
            $q->where('slug', 'manager');
        })->first();

        if (!$manager) {
            $manager = User::first();
        }

        $properties = [
            [
                'manager_id' => $manager->id,
                'name' => 'Skyline Penthouse',
                'category' => 'Modern Apartments',
                'type' => 'Rent',
                'floors' => 12,
                'description' => 'A luxury penthouse with city view in Gulberg, Lahore. This premium property offers state-of-the-art amenities and breathtaking views of the city skyline.',
                'address' => '12th Floor, Skyline Towers',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'zip' => '54000',
                'image' => 'https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=800&auto=format&fit=crop&q=60',
            ],
            [
                'manager_id' => $manager->id,
                'name' => 'Elite Villa',
                'category' => 'Luxury Villas',
                'type' => 'Buy',
                'floors' => 2,
                'description' => 'Modern 5-bedroom villa in DHA Phase 6. Features a private pool, landscaped garden, and contemporary architecture.',
                'address' => 'Plot 4, DHA Phase 6',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'zip' => '75500',
                'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'manager_id' => $manager->id,
                'name' => 'Central Office Space',
                'category' => 'Office Spaces',
                'type' => 'Lease',
                'floors' => 5,
                'description' => 'Spacious office floors in the heart of Blue Area, Islamabad. Ideal for corporate headquarters.',
                'address' => 'Plot 24, Blue Area',
                'city' => 'Islamabad',
                'state' => 'ICT',
                'zip' => '44000',
                'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=800&q=80',
            ]
        ];

        foreach ($properties as $propData) {
            $property = Property::updateOrCreate(['name' => $propData['name']], $propData);

            // Clear existing units to avoid duplicates
            $property->units()->delete();

            // Add some units
            for ($i = 1; $i <= 3; $i++) {
                $property->units()->create([
                    'unit_number' => 'U-' . $i,
                    'type' => $property->category == 'Office Spaces' ? 'Commercial' : 'Residential',
                    'rent_amount' => 80000 + ($i * 15000),
                    'bedrooms' => 2 + $i,
                    'bathrooms' => 2 + $i,
                    'sqft' => 1500 + ($i * 500),
                    'marla' => (1500 + ($i * 500)) / 225,
                    'status' => 'vacant'
                ]);
            }
        }
    }
}
