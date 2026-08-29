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
                'description' => 'A luxury penthouse with panoramic city view in Gulberg, Lahore. Offers state-of-the-art amenities, private elevator access, and breathtaking views of the city skyline.',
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
                'description' => 'Modern 5-bedroom villa in DHA Phase 6. Features a private pool, landscaped garden, contemporary minimalist architecture, and smart home automation.',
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
                'description' => 'Spacious open-concept office floors in the heart of Blue Area, Islamabad. Ideal for corporate headquarters, fintech firms, and executive offices.',
                'address' => 'Plot 24, Blue Area',
                'city' => 'Islamabad',
                'state' => 'ICT',
                'zip' => '44000',
                'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'manager_id' => $manager->id,
                'name' => 'Aston Luxury Estate',
                'category' => 'Luxury Villas',
                'type' => 'Rent',
                'floors' => 3,
                'description' => 'Architectural triumph overlooking the hills of Margalla. Boasts double-height ceilings, Italian marble flooring, infinity pool, and dedicated staff quarters.',
                'address' => 'Sector E-7, Hillside Road',
                'city' => 'Islamabad',
                'state' => 'ICT',
                'zip' => '44000',
                'image' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'manager_id' => $manager->id,
                'name' => 'Malibu Ocean Residence',
                'category' => 'Luxury Villas',
                'type' => 'Buy',
                'floors' => 2,
                'description' => 'Stunning beachfront estate featuring floor-to-ceiling glass expanses, private dock access, outdoor entertaining pavilions, and curated designer furnishings.',
                'address' => 'Clifton Beach Promenade',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'zip' => '75600',
                'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'manager_id' => $manager->id,
                'name' => 'The Palm Haven',
                'category' => 'Modern Apartments',
                'type' => 'Rent',
                'floors' => 18,
                'description' => 'Ultra-chic 3-bedroom duplex with private rooftop terrace, integrated Gaggenau appliances, and 24/7 bespoke concierge service in downtown Lahore.',
                'address' => '88 Mall Road',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'zip' => '54000',
                'image' => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'manager_id' => $manager->id,
                'name' => 'Summit Commercial Tower',
                'category' => 'Office Spaces',
                'type' => 'Lease',
                'floors' => 14,
                'description' => 'Prime corporate floors with LEED Gold energy certification, high-speed fiber backbone, conference center facilities, and multi-tier biometric security.',
                'address' => 'Main Boulevard, Gulberg III',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'zip' => '54660',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'manager_id' => $manager->id,
                'name' => 'Marina Heights Duplex',
                'category' => 'Modern Apartments',
                'type' => 'Rent',
                'floors' => 8,
                'description' => 'Spectacular sea-view duplex residence with bespoke wood paneling, private sauna, temperature-controlled wine room, and dedicated underground parking bays.',
                'address' => 'DHA Phase 8, Creek Avenue',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'zip' => '75500',
                'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'manager_id' => $manager->id,
                'name' => 'The Grand Oasis Estate',
                'category' => 'Luxury Villas',
                'type' => 'Buy',
                'floors' => 2,
                'description' => 'Sprawling 10-kanal residence enclosed by manicured gardens, private tennis court, detached guest lodge, and high-specification security perimeter.',
                'address' => 'Chak Shahzad Farms',
                'city' => 'Islamabad',
                'state' => 'ICT',
                'zip' => '44000',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'manager_id' => $manager->id,
                'name' => 'Boulevard Executive Suites',
                'category' => 'Office Spaces',
                'type' => 'Lease',
                'floors' => 6,
                'description' => 'Boutique office suites designed for venture capital, legal, and private equity firms. Fully furnished with ergonomic designer workstations and executive boardrooms.',
                'address' => 'Jinnah Avenue, Sector F-6',
                'city' => 'Islamabad',
                'state' => 'ICT',
                'zip' => '44000',
                'image' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800&q=80',
            ]
        ];

        foreach ($properties as $propData) {
            $property = Property::updateOrCreate(['name' => $propData['name']], $propData);

            // Add or ensure units
            if ($property->units()->count() === 0) {
                for ($i = 1; $i <= 3; $i++) {
                    $property->units()->create([
                        'unit_number' => 'U-' . $i,
                        'type' => $property->category == 'Office Spaces' ? 'Commercial' : 'Residential',
                        'rent_amount' => 120000 + ($i * 35000),
                        'bedrooms' => 2 + $i,
                        'bathrooms' => 2 + $i,
                        'sqft' => 1800 + ($i * 600),
                        'marla' => round((1800 + ($i * 600)) / 225, 1),
                        'status' => 'vacant'
                    ]);
                }
            }
        }
    }
}
