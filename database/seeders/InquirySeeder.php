<?php

namespace Database\Seeders;

use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $properties = Property::all();
        if ($properties->isEmpty()) {
            return;
        }

        $sampleInquiries = [
            [
                'name' => 'Tariq Mansoor',
                'email' => 'tariq.mansoor@example.com',
                'phone' => '+92 300 8472910',
                'message' => 'Interested in purchasing the DHA Phase 6 Villa. Could we arrange a private weekend inspection?',
                'status' => 'new',
            ],
            [
                'name' => 'Ayesha Siddiqui',
                'email' => 'ayesha.s@example.com',
                'phone' => '+92 321 4455667',
                'message' => 'Looking for corporate tenancy details regarding Blue Area Corporate Plaza for our tech firm.',
                'status' => 'contacted',
            ],
            [
                'name' => 'Bilal Hashmi',
                'email' => 'bilal.hashmi@example.com',
                'phone' => '+92 333 5192834',
                'message' => 'Requesting verified title deed inspection for Margalla Hills Designer Haven.',
                'status' => 'in_progress',
            ],
            [
                'name' => 'Zainab Qureshi',
                'email' => 'zainab.q@example.com',
                'phone' => '+92 345 9988112',
                'message' => 'Interested in lease terms for the Skyline Luxury Penthouse in Gulberg.',
                'status' => 'resolved',
            ],
            [
                'name' => 'Dr. Kamran Javed',
                'email' => 'kamran.javed@example.com',
                'phone' => '+92 301 7766554',
                'message' => 'Inquiring about immediate occupancy for Clifton Seaview Waterfront Mansion.',
                'status' => 'new',
            ],
        ];

        foreach ($sampleInquiries as $idx => $data) {
            $prop = $properties[$idx % $properties->count()];
            Inquiry::updateOrCreate(
                ['email' => $data['email'], 'property_id' => $prop->id],
                array_merge($data, ['property_id' => $prop->id])
            );
        }
    }
}
