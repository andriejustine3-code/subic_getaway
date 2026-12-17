<?php

namespace Database\Seeders;

use App\Models\Hotel;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        if (Hotel::exists()) {
            return;
        }

        $hotels = [
            [
                'name' => 'Seorabeol Grand Leisure Hotel',
                'description' => 'A casual, family-friendly 3-star property with a vibrant vibe, located right along Waterfront Road in the Subic Bay Freeport Zone. The hotel places you directly on the active waterfront strip with easier access to scenic views, seaside bars, and coastal dining. It is a favourite among families and event organisers thanks to its generous function spaces and warm, welcoming service.',
                'image' => 'images/hotel.jpg',
                'features' => [
                    ['title' => 'Waterfront Location', 'description' => 'Step out of the lobby and onto the Waterfront Road promenade, with sunset views over Subic Bay and a short walk to restaurants and seaside bars.', 'image' => 'images/boats.jpg'],
                    ['title' => 'Grand Ballroom', 'description' => 'A flexible function hall that can host weddings, corporate events, and celebrations for up to 300 guests, with in-house catering options.', 'image' => null],
                    ['title' => 'Poolside Bar', 'description' => 'A relaxed open-air bar serving tropical drinks and light bites beside the outdoor pool.', 'image' => 'images/yacht.jpg'],
                ],
                'amenities' => [
                    ['title' => 'Free High-Speed Wi-Fi', 'description' => 'Complimentary internet access in all guest rooms and public areas.', 'image' => null],
                    ['title' => 'Air-Conditioned Rooms', 'description' => 'Every room is fully air-conditioned with a private bathroom and hot shower.', 'image' => null],
                    ['title' => 'Daily Housekeeping', 'description' => 'Friendly housekeeping staff refresh your room every day of your stay.', 'image' => 'images/summerTrees.jpg'],
                ],
                'rooms' => [
                    ['name' => 'Standard Room', 'price' => 2499.00, 'description' => 'A comfortable room for two with a queen-sized bed, air conditioning, cable TV, and a private bathroom. Ideal for short weekend getaways.', 'image' => 'images/hotel.jpg'],
                    ['name' => 'Deluxe Room', 'price' => 3499.00, 'description' => 'A more spacious room with a king-sized bed, a seating corner, and a view of the pool area. Includes complimentary breakfast for two.', 'image' => null],
                    ['name' => 'Family Suite', 'price' => 4999.00, 'description' => 'Two connected sleeping areas, a small living space, and a private bathroom — perfect for families or small groups travelling together.', 'image' => 'images/lighthouse2.jpg'],
                ],
            ],
            [
                'name' => 'Subic Bay Peninsular Hotel',
                'description' => 'A cozy 3-star property located near the entrance of the free zone and Olongapo City. The Peninsular offers spacious, smoke-free rooms and a quiet garden setting that makes it a practical base for business travellers and families exploring Subic Bay.',
                'image' => 'images/building.jpg',
                'features' => [
                    ['title' => 'Garden Courtyard', 'description' => 'A shaded courtyard where guests can enjoy breakfast, read, or simply unwind after a day of sightseeing.', 'image' => 'images/summerTrees.jpg'],
                    ['title' => 'Business Center', 'description' => 'Work-friendly facilities including printing, copying, and meeting space for small groups.', 'image' => null],
                    ['title' => 'In-House Café', 'description' => 'A casual café serving local favourites and light meals throughout the day.', 'image' => null],
                ],
                'amenities' => [
                    ['title' => 'Free Parking', 'description' => 'Secure on-site parking is available for guests travelling by car.', 'image' => null],
                    ['title' => '24-Hour Front Desk', 'description' => 'Our front desk team is available around the clock to assist with arrivals and requests.', 'image' => null],
                    ['title' => 'Non-Smoking Rooms', 'description' => 'All guest rooms and indoor public areas are strictly smoke-free.', 'image' => null],
                ],
                'rooms' => [
                    ['name' => 'Deluxe King', 'price' => 3299.00, 'description' => 'A spacious room with a king bed, work desk, air conditioning, and a private bathroom. Good for couples or solo business travellers.', 'image' => null],
                    ['name' => 'Deluxe Twin', 'price' => 3299.00, 'description' => 'Two comfortable single beds, a seating area, and all the essentials for a restful stay with a friend or colleague.', 'image' => 'images/hotel.jpg'],
                    ['name' => 'Deluxe Quad', 'price' => 4599.00, 'description' => 'A large room with two queen beds, ideal for families or a group of four exploring Subic on a budget.', 'image' => null],
                ],
            ],
            [
                'name' => 'Camayan Beach Resort',
                'description' => 'A relaxed 4-star beachfront destination nestled inside the protected West Ilanin Forest Area. Surrounded by lush rainforest and a clean marine sanctuary, Camayan is favoured by families and nature lovers who want a true beach vacation rather than just a city stay. The resort sits directly beside Ocean Adventure Park.',
                'image' => 'images/beachPeople.jpg',
                'features' => [
                    ['title' => 'Private Beachfront', 'description' => 'A calm, clean stretch of beach reserved for resort guests, with soft sand and gentle swimming waters.', 'image' => 'images/subicBeach.jpg'],
                    ['title' => 'Marine Sanctuary', 'description' => 'Snorkel or dive in a protected marine sanctuary teeming with colourful fish and healthy coral.', 'image' => 'images/birdshotBeach.jpg'],
                    ['title' => 'Beach Bar & Grill', 'description' => 'Fresh seafood, grilled favourites, and cold drinks served right beside the shore.', 'image' => null],
                ],
                'amenities' => [
                    ['title' => 'Free Breakfast', 'description' => 'A hearty breakfast is included with every room booking.', 'image' => null],
                    ['title' => 'Beach Towels', 'description' => 'Complimentary beach towels are provided for all guests.', 'image' => null],
                    ['title' => 'Family Rooms', 'description' => 'Connecting and extra-bed options are available for families with children.', 'image' => 'images/beachPeople.jpg'],
                ],
                'rooms' => [
                    ['name' => 'Garden View Room', 'price' => 5499.00, 'description' => 'Wake up to the rainforest with a garden-facing room featuring a queen bed, private veranda, and modern bathroom.', 'image' => 'images/summerTrees.jpg'],
                    ['name' => 'Beachfront Cottage', 'price' => 7999.00, 'description' => 'A standalone cottage steps from the sand, with a king bed, outdoor seating, and uninterrupted views of the bay.', 'image' => 'images/subicBeach.jpg'],
                ],
            ],
            [
                'name' => 'Subic Bay Venezia Hotel',
                'description' => 'Conveniently located in the heart of the Central Business District of the Freeport, near shopping malls, duty-free shops, entertainment zones, and beach resorts. Venezia puts customers first and offers good value for money, making it a reliable choice for both leisure and business travellers.',
                'image' => 'images/lighthouse.jpg',
                'features' => [
                    ['title' => 'Function Rooms', 'description' => 'Palazzo, Piazza, and Pazzano function rooms are available for meetings, seminars, and intimate celebrations.', 'image' => null],
                    ['title' => 'New Feng Huang Restaurant', 'description' => 'An in-house restaurant serving Chinese and Filipino favourites in a comfortable setting.', 'image' => 'images/lighthouse2.jpg'],
                    ['title' => 'Central Business District', 'description' => 'Walk to duty-free shops, cafés, and entertainment spots from the hotel lobby.', 'image' => null],
                ],
                'amenities' => [
                    ['title' => 'Free Wi-Fi', 'description' => 'Stay connected with complimentary Wi-Fi in rooms and common areas.', 'image' => null],
                    ['title' => 'Concierge Service', 'description' => 'Our team can arrange tours, transport, and restaurant reservations.', 'image' => null],
                    ['title' => 'Laundry Service', 'description' => 'Same-day laundry and pressing services are available on request.', 'image' => null],
                ],
                'rooms' => [
                    ['name' => 'Superior Room', 'price' => 5499.00, 'description' => 'A refined room with a king bed, city views, cable TV, and a well-appointed private bathroom.', 'image' => 'images/lighthouse2.jpg'],
                    ['name' => 'Executive Suite', 'price' => 8999.00, 'description' => 'A generous suite with a separate living area, dining table, and premium bay-facing views.', 'image' => 'images/port.jpg'],
                ],
            ],
            [
                'name' => 'Subic Bay Backpackers Lodge',
                'description' => 'A friendly budget stay for solo travellers, students, and small groups. The lodge offers simple, clean rooms, a shared lounge, and easy access to the freeport’s beaches and adventure parks. It is a great base if you plan to spend more time exploring and less time in your room.',
                'image' => null,
                'features' => [
                    ['title' => 'Shared Lounge', 'description' => 'A comfortable common area with books, board games, and a TV — a great place to meet other travellers.', 'image' => null],
                    ['title' => 'Bicycle Rental', 'description' => 'Rent a bicycle at the front desk and explore the waterfront at your own pace.', 'image' => null],
                ],
                'amenities' => [
                    ['title' => 'Free Wi-Fi', 'description' => 'Reliable Wi-Fi is available throughout the lodge.', 'image' => null],
                    ['title' => 'Secure Lockers', 'description' => 'Personal lockers are provided in every dormitory room.', 'image' => null],
                    ['title' => 'Common Kitchen', 'description' => 'Guests are welcome to use the shared kitchen and dining area.', 'image' => null],
                ],
                'rooms' => [
                    ['name' => 'Bunk Bed', 'price' => 899.00, 'description' => 'A single bunk in a clean, air-conditioned dormitory room with a shared bathroom and secure locker.', 'image' => null],
                    ['name' => 'Private Twin Room', 'price' => 1599.00, 'description' => 'A simple private room with two single beds, a fan, and a shared bathroom — ideal for friends travelling together.', 'image' => null],
                ],
            ],
        ];

        foreach ($hotels as $data) {
            $features = $data['features'];
            $amenities = $data['amenities'];
            $rooms = $data['rooms'];

            unset($data['features'], $data['amenities'], $data['rooms']);

            $hotel = Hotel::create($data);

            $hotel->features()->createMany($features);
            $hotel->amenities()->createMany($amenities);
            $hotel->rooms()->createMany($rooms);
        }
    }
}
