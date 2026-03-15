<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Testimonial::create([
            'customer_name' => 'Sarah J.',
            'rating' => 5,
            'content' => 'The texture is like emerald silk. Truly superior quality that you cannot find elsewhere.',
            'avatar' => 'https://i.pravatar.cc/150?u=sarah'
        ]);

        \App\Models\Testimonial::create([
            'customer_name' => 'Kenji T.',
            'rating' => 5,
            'content' => 'Fastest shipping I\'ve seen in the tea world. The packaging was also very premium.',
            'avatar' => 'https://i.pravatar.cc/150?u=kenji'
        ]);

        \App\Models\Testimonial::create([
            'customer_name' => 'Amelia R.',
            'rating' => 5,
            'content' => 'This matcha has changed my morning routine. The energy is clean and sustained.',
            'avatar' => 'https://i.pravatar.cc/150?u=amelia'
        ]);
        
        \App\Models\Testimonial::create([
            'customer_name' => 'David W.',
            'rating' => 5,
            'content' => 'Absolutely stunning color and taste. The ceremonial grade is top-tier.',
            'avatar' => 'https://i.pravatar.cc/150?u=david'
        ]);
    }
}
