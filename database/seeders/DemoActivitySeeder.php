<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Message;
use Illuminate\Database\Seeder;

class DemoActivitySeeder extends Seeder
{
    public function run(): void
    {
        if (Booking::exists()) {
            return;
        }

        $seorabeol = Hotel::where('name', 'Seorabeol Grand Leisure Hotel')->first();
        $camayan = Hotel::where('name', 'Camayan Beach Resort')->first();
        $venezia = Hotel::where('name', 'Subic Bay Venezia Hotel')->first();

        if ($seorabeol && $camayan && $venezia) {
            Booking::create([
                'hotel_id' => $seorabeol->id,
                'room_id' => $seorabeol->rooms()->first()?->id,
                'name' => 'Maria Santos',
                'email' => 'maria.santos@example.com',
                'phone' => '+63 917 555 0101',
                'arrival_date' => now()->addDays(14)->toDateString(),
                'departure_date' => now()->addDays(17)->toDateString(),
                'adults' => 2,
                'children' => 1,
                'preferred_contact' => 'email',
                'notes' => 'Please prepare a room with a bay view if possible.',
                'status' => 'pending',
            ]);

            Booking::create([
                'hotel_id' => $camayan->id,
                'room_id' => $camayan->rooms()->skip(1)->first()?->id,
                'name' => 'Daniel Reyes',
                'email' => 'daniel.reyes@example.com',
                'phone' => '+63 918 555 0117',
                'arrival_date' => now()->addDays(30)->toDateString(),
                'departure_date' => now()->addDays(33)->toDateString(),
                'adults' => 2,
                'children' => 0,
                'preferred_contact' => 'phone',
                'notes' => 'Celebrating an anniversary — late check-in around 8 PM.',
                'status' => 'confirmed',
            ]);

            Booking::create([
                'hotel_id' => $venezia->id,
                'room_id' => $venezia->rooms()->first()?->id,
                'name' => 'Alyssa Cruz',
                'email' => 'alyssa.cruz@example.com',
                'phone' => null,
                'arrival_date' => now()->addDays(7)->toDateString(),
                'departure_date' => now()->addDays(9)->toDateString(),
                'adults' => 1,
                'children' => 0,
                'preferred_contact' => 'email',
                'notes' => 'Solo traveller, arriving by bus from Manila.',
                'status' => 'cancelled',
            ]);
        }

        Message::create([
            'name' => 'Joshua Dela Cruz',
            'email' => 'joshua.delacruz@example.com',
            'phone' => '+63 920 555 0199',
            'subject' => 'Group booking inquiry',
            'message' => 'Hi! We are a group of 12 students planning a 3-day trip next month. Do you offer group rates for the Seorabeol Grand Leisure Hotel? We would also like to know if breakfast can be included.',
            'is_read' => false,
        ]);

        Message::create([
            'name' => 'Ella Garcia',
            'email' => 'ella.garcia@example.com',
            'phone' => null,
            'subject' => 'Beach access',
            'message' => 'Good day! Is the beach at Camayan Beach Resort open to day visitors, or is it exclusive to checked-in guests? Thank you.',
            'is_read' => true,
        ]);
    }
}
