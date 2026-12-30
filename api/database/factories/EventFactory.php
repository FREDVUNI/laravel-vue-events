<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EventFactory extends Factory
{
    private static int $cursor = 0;

    /**
     * A catalog of realistic sample events, cycled through in order so
     * seeded data reads like a real listings page instead of Faker text.
     */
    private static array $catalog = [
        [
            'title' => 'Kampala Colour Splash Festival',
            'description' => "Uganda's biggest open-air colour festival returns with live DJs, food trucks, and an all-day paint-powder celebration. Daytime family sessions give way to an evening concert under the lights.",
            'location' => 'Lugogo Cricket Oval, Kampala',
            'image' => 'https://images.unsplash.com/photo-1603228254119-e6a4d095dc59?auto=format&fit=crop&w=1200&q=80',
            'start_in_days' => 9,
            'duration_days' => 1,
            'price' => 50000,
            'category' => 'Festival',
        ],
        [
            'title' => 'Kampala Food & Drink Expo',
            'description' => 'Sample dishes and drinks from more than 40 local restaurants, breweries, and vendors, with live cooking demonstrations and tastings running all weekend.',
            'location' => 'Freedom City Grounds, Kampala',
            'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1200&q=80',
            'start_in_days' => 16,
            'duration_days' => 2,
            'price' => 30000,
            'category' => 'Food & Drink',
        ],
        [
            'title' => 'Kampala Live Nights: Afrobeat Edition',
            'description' => "An evening of live Afrobeat performances from some of the region's rising acts, with food stalls and a licensed bar on site.",
            'location' => 'Kololo Airstrip Grounds, Kampala',
            'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',
            'start_in_days' => 30,
            'duration_days' => 1,
            'price' => 80000,
            'category' => 'Music',
        ],
        [
            'title' => 'Uganda Tech & Innovation Summit',
            'description' => "A day of keynotes, panels, and a startup pitch competition bringing together founders, developers, and investors from Uganda's growing tech ecosystem.",
            'location' => 'Kampala Innovation Hub, Nakawa',
            'image' => 'https://images.unsplash.com/photo-1591115765373-5207764f72e7?auto=format&fit=crop&w=1200&q=80',
            'start_in_days' => 22,
            'duration_days' => 1,
            'price' => 100000,
            'category' => 'Tech',
        ],
        [
            'title' => 'Kampala City Charity Marathon',
            'description' => 'A 5K, 10K, and half-marathon through central Kampala raising funds for local education charities, with routes suited to first-time runners and veterans alike.',
            'location' => 'Garden City, Kampala',
            'image' => 'https://images.unsplash.com/photo-1452626038306-9aae5e071dd3?auto=format&fit=crop&w=1200&q=80',
            'start_in_days' => 14,
            'duration_days' => 1,
            'price' => 20000,
            'category' => 'Sports',
        ],
        [
            'title' => 'Founders & Investors Networking Night',
            'description' => 'An evening mixer connecting early-stage founders with angel investors and venture funds active in East Africa, followed by a round of lightning pitches.',
            'location' => 'Golf Course Terrace, Kampala',
            'image' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1200&q=80',
            'start_in_days' => 12,
            'duration_days' => 1,
            'price' => 0,
            'category' => 'Networking',
        ],
        [
            'title' => 'Uganda Arts & Culture Fair',
            'description' => 'A two-day showcase of Ugandan visual art, traditional dance, and craft markets, with workshops for both children and adults.',
            'location' => 'Uganda National Museum Grounds, Kampala',
            'image' => 'https://images.unsplash.com/photo-1531243269054-5ebf6f34081e?auto=format&fit=crop&w=1200&q=80',
            'start_in_days' => 35,
            'duration_days' => 2,
            'price' => 10000,
            'category' => 'Arts & Culture',
        ],
        [
            'title' => 'Digital Skills Bootcamp for Youth',
            'description' => 'A free, hands-on weekend bootcamp teaching the basics of web development and digital marketing to young job seekers, led by local industry volunteers.',
            'location' => 'Victoria University Campus, Kampala',
            'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80',
            'start_in_days' => 20,
            'duration_days' => 1,
            'price' => 0,
            'category' => 'Education',
        ],
        [
            'title' => 'Kampala Community Cleanup & Picnic',
            'description' => 'A morning community cleanup along the park grounds followed by an afternoon picnic, games, and live music for volunteers and families.',
            'location' => 'Centenary Park, Kampala',
            'image' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1200&q=80',
            'start_in_days' => 7,
            'duration_days' => 1,
            'price' => 0,
            'category' => 'Community',
        ],
        [
            'title' => 'Comedy Night Live: Kampala Edition',
            'description' => "An evening of stand-up from Uganda's sharpest comedic voices, plus a couple of surprise guest sets.",
            'location' => 'Theatre La Bonita, Kampala',
            'image' => 'https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?auto=format&fit=crop&w=1200&q=80',
            'start_in_days' => 27,
            'duration_days' => 1,
            'price' => 40000,
            'category' => 'Comedy',
        ],
    ];

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $spec = self::$catalog[self::$cursor % count(self::$catalog)];
        self::$cursor++;

        return [
            'title'       => $spec['title'],
            'description' => $spec['description'],
            'location'    => $spec['location'],
            'slug'        => Str::slug($spec['title']),
            'image'       => $spec['image'],
            'start_date'  => now()->addDays($spec['start_in_days']),
            'end_date'    => now()->addDays($spec['start_in_days'] + $spec['duration_days']),
            'price'       => $spec['price'],
            'category'    => $spec['category'],
        ];
    }
}
